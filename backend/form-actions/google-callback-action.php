<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();

include __DIR__ . "/../settings/app-settings.php";
include_once __DIR__ . "/../database-queries/user-queries.php";

$homePage = BASE_URL . "/frontend/pages/home.php";
$dashboardPage = BASE_URL . "/frontend/pages/admin/dashboard.php";

$returnUrl = $homePage;

if (isset($_SESSION["google_return_url"])) {
    $returnUrl = $_SESSION["google_return_url"];
}


function goBackWithError($message, $returnUrl) {
    unset($_SESSION["google_state"]);
    unset($_SESSION["google_return_url"]);

    $_SESSION["auth_errors"] = ["email" => $message];
    $_SESSION["auth_mode"] = "login";

    header("Location: " . $returnUrl);
    exit;
}


function sendGoogleRequest($url, $postFields, $accessToken) {
    $curl = curl_init($url);

    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 15);

    if ($postFields != null) {
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postFields));
    }

    if ($accessToken != "") {
        curl_setopt($curl, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $accessToken]);
    }

    $response = curl_exec($curl);
    curl_close($curl);

    if ($response === false) {
        return null;
    }

    return json_decode($response, true);
}


if (isset($_GET["error"])) {
    goBackWithError("Google sign-in was cancelled.", $returnUrl);
}

if (!isset($_GET["state"]) || !isset($_SESSION["google_state"])) {
    goBackWithError("Google sign-in could not be checked. Please try again.", $returnUrl);
}

if (!hash_equals($_SESSION["google_state"], $_GET["state"])) {
    goBackWithError("Google sign-in could not be checked. Please try again.", $returnUrl);
}

if (!isset($_GET["code"]) || is_array($_GET["code"])) {
    goBackWithError("Google sign-in did not finish. Please try again.", $returnUrl);
}

$tokenData = sendGoogleRequest("https://oauth2.googleapis.com/token", [
    "code" => $_GET["code"],
    "client_id" => GOOGLE_CLIENT_ID,
    "client_secret" => GOOGLE_CLIENT_SECRET,
    "redirect_uri" => GOOGLE_REDIRECT_URI,
    "grant_type" => "authorization_code"
], "");

if ($tokenData == null || !isset($tokenData["access_token"])) {
    goBackWithError("We could not connect to Google. Please try again.", $returnUrl);
}

$googleUser = sendGoogleRequest("https://www.googleapis.com/oauth2/v3/userinfo", null, $tokenData["access_token"]);

if ($googleUser == null || !isset($googleUser["email"])) {
    goBackWithError("We could not get your email from Google. Please try again.", $returnUrl);
}

if (!isset($googleUser["email_verified"]) || $googleUser["email_verified"] != true) {
    goBackWithError("Your Google email is not verified.", $returnUrl);
}

$email = strtolower($googleUser["email"]);

$firstName = "";
$lastName = "";

if (isset($googleUser["given_name"])) {
    $firstName = $googleUser["given_name"];
}

if (isset($googleUser["family_name"])) {
    $lastName = $googleUser["family_name"];
}

if ($firstName == "") {
    $firstName = "HelpHive";
}

if ($lastName == "") {
    $lastName = "User";
}

$keepGoingOnFailure = true;
include __DIR__ . "/../settings/database-connection.php";

if ($connectionFailed) {
    goBackWithError("We could not reach the database right now. Please try again later.", $returnUrl);
}

$user = getUserByEmail($connection, $email);

if ($user == null) {
    $newUser = [
        "first_name" => $firstName,
        "last_name" => $lastName,
        "email" => $email,
        "password" => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
        "location" => "",
        "profile_image" => getRandomProfileImage()
    ];

    $userId = saveUser($connection, $newUser);

    if ($userId == 0) {
        goBackWithError("We could not create your account. Please try again.", $returnUrl);
    }

    $user = getUserByEmail($connection, $email);
}

unset($_SESSION["google_state"]);
unset($_SESSION["google_return_url"]);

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
