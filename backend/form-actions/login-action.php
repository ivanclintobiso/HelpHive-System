<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();
stopIfCsrfInvalid();

include __DIR__ . "/../settings/app-settings.php";
include __DIR__ . "/../database-queries/login-attempt-queries.php";

$homePage = BASE_URL . "/frontend/pages/home.php";
$dashboardPage = BASE_URL . "/frontend/pages/admin/dashboard.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $homePage);
    exit;
}


function getPostText($name) {
    if (!isset($_POST[$name])) {
        return "";
    }

    if (is_array($_POST[$name])) {
        return "";
    }

    return trim($_POST[$name]);
}

function getPostPassword() {
    if (!isset($_POST["password"])) {
        return "";
    }

    if (is_array($_POST["password"])) {
        return "";
    }

    return $_POST["password"];
}

function getReturnUrl($homePage) {
    $url = getPostText("return_url");

    if ($url == "") {
        return $homePage;
    }

    if (substr($url, 0, 1) != "/") {
        return $homePage;
    }

    if (substr($url, 0, 2) == "//") {
        return $homePage;
    }

    if (strpos($url, "\\") !== false) {
        return $homePage;
    }

    return $url;
}


$returnUrl = getReturnUrl($homePage);

$email = getPostText("email");
$password = getPostPassword();

$errors = [];

if ($email == "") {
    $errors["email"] = "Please enter your email.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
}

if ($password == "") {
    $errors["password"] = "Please enter your password.";
}

$user = null;
$attemptConnection = null;

if (count($errors) == 0) {

    $databaseFailed = false;

    $keepGoingOnFailure = true;
    include __DIR__ . "/../settings/database-connection.php";

    if ($connectionFailed) {
        $databaseFailed = true;
    } else {
        $attemptConnection = $connection;
    }

    if ($databaseFailed) {

        $errors["email"] = "We could not reach the database right now. Please try again later.";

    } else if (isLoginLocked($attemptConnection, $email)) {

        $minutesLeft = getLoginLockMinutesLeft($attemptConnection, $email);
        $errors["password"] = "Too many wrong passwords. Please try again in " . $minutesLeft . " minute(s).";

    } else {

        include_once __DIR__ . "/../database-queries/user-queries.php";

        $user = getUserByEmail($connection, $email);

        if ($user == null) {
            $errors["email"] = "No account was found with that email.";
        } else if (!password_verify($password, $user["password"])) {
            $errors["password"] = "Incorrect password. Please try again.";
        }

    }

    if (count($errors) > 0 && !$databaseFailed) {
        addFailedLogin($attemptConnection, $email);
    }

    if (count($errors) == 0) {
        clearFailedLogins($attemptConnection, $email);
    }
}

if (count($errors) > 0) {
    $_SESSION["auth_errors"] = $errors;
    $_SESSION["auth_old"] = ["email" => $email];
    $_SESSION["auth_mode"] = "login";

    header("Location: " . $returnUrl);
    exit;
}

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["first_name"];
$_SESSION["role"] = $user["role"];
$_SESSION["profile_image"] = $user["profile_image"];

if ($user["status"] == "banned") {
    $_SESSION["is_banned"] = true;
    $_SESSION["ban_reason"] = $user["ban_reason"];
}

if ($user["role"] == "admin") {
    header("Location: " . $dashboardPage);
    exit;
}

header("Location: " . $returnUrl);
exit;