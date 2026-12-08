<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();
stopIfCsrfInvalid();

include __DIR__ . "/../settings/app-settings.php";
include __DIR__ . "/../database-queries/user-queries.php";
include __DIR__ . "/../database-queries/password-reset-queries.php";

$homePage = BASE_URL . "/frontend/pages/home.php";


function getPostText($name) {
    if (!isset($_POST[$name])) {
        return "";
    }

    if (is_array($_POST[$name])) {
        return "";
    }

    return trim($_POST[$name]);
}

function getPostPassword($name) {
    if (!isset($_POST[$name])) {
        return "";
    }

    if (is_array($_POST[$name])) {
        return "";
    }

    return $_POST[$name];
}

function getReturnUrl($homePage) {
    $url = "";

    if (isset($_POST["return_url"]) && !is_array($_POST["return_url"])) {
        $url = trim($_POST["return_url"]);
    }

    if (isset($_GET["return_url"]) && !is_array($_GET["return_url"])) {
        $url = trim($_GET["return_url"]);
    }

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

function goBack($returnUrl) {
    $_SESSION["auth_mode"] = "forgot";

    header("Location: " . $returnUrl);
    exit;
}

function clearResetSession() {
    unset($_SESSION["reset_step"]);
    unset($_SESSION["reset_email"]);
    unset($_SESSION["reset_verified"]);
    unset($_SESSION["reset_errors"]);
    unset($_SESSION["reset_message"]);
    unset($_SESSION["reset_show_code"]);
    unset($_SESSION["reset_done_test"]);
    unset($_SESSION["test_reset_request"]);
}

function openResetConnection($email) {
    if (isTestEmail($email)) {
        return null;
    }

    $keepGoingOnFailure = true;
    include __DIR__ . "/../settings/database-connection.php";

    if ($connectionFailed) {
        return false;
    }

    return $connection;
}

function getPlural($number, $word) {
    if ($number == 1) {
        return $word;
    }

    return $word . "s";
}

function secondsSince($dateText) {
    return time() - strtotime($dateText);
}

function requestCode($email) {
    $result = ["error" => "", "show_code" => "", "dev_note" => ""];

    $connection = openResetConnection($email);

    if ($connection === false) {
        $result["error"] = "We are having trouble connecting to our system right now. Please try again in a few minutes.";
        return $result;
    }

    if ($connection != null) {
        $user = getUserByEmail($connection, $email);

        if ($user == null) {
            if (!SEND_REAL_EMAIL) {
                $result["dev_note"] = "Test note: no account uses this email, so no code was created.";
            }

            return $result;
        }
    }

    $oldRequest = getResetRequest($connection, $email);

    if ($oldRequest != null) {
        $secondsPassed = secondsSince($oldRequest["created_at"]);

        if ($secondsPassed < RESET_RESEND_SECONDS) {
            $secondsLeft = RESET_RESEND_SECONDS - $secondsPassed;
            $result["error"] = "A code was already sent to " . maskEmail($email) . ". For your security, please wait " . $secondsLeft . " more " . getPlural($secondsLeft, "second") . " before asking for another code.";
            return $result;
        }
    }

    $code = makeResetCode();
    $isSaved = saveResetRequest($connection, $email, $code);

    if (!$isSaved) {
        $result["error"] = "We could not create your reset code right now. Please try again in a moment.";
        return $result;
    }

    if ($connection == null || !SEND_REAL_EMAIL) {
        $result["show_code"] = $code;
        return $result;
    }

    $isSent = sendResetEmail($email, $code);

    if (!$isSent) {
        deleteResetRequests($connection, $email);
        $result["error"] = "We could not send the email to " . maskEmail($email) . ". Please check that the address is correct, then try again in a few minutes.";
    }

    return $result;
}


$returnUrl = getReturnUrl($homePage);

if (isset($_GET["restart"])) {
    clearResetSession();
    $_SESSION["reset_step"] = "email";

    goBack($returnUrl);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $returnUrl);
    exit;
}

$step = getPostText("step");

unset($_SESSION["reset_errors"]);
unset($_SESSION["reset_message"]);


if ($step == "email") {

    $email = strtolower(getPostText("email"));

    $_SESSION["reset_step"] = "email";
    $_SESSION["reset_email"] = $email;

    if ($email == "") {
        $_SESSION["reset_errors"] = ["email" => "Please enter the email address you used to register your HelpHive account."];
        goBack($returnUrl);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["reset_errors"] = ["email" => "That email address does not look right. Please check it and try again, for example name@example.com."];
        goBack($returnUrl);
    }

    $result = requestCode($email);

    if ($result["error"] != "") {
        $_SESSION["reset_errors"] = ["email" => $result["error"]];
        goBack($returnUrl);
    }

    $_SESSION["reset_step"] = "code";
    $_SESSION["reset_show_code"] = $result["show_code"];
    $_SESSION["reset_message"] = $result["dev_note"];

    goBack($returnUrl);
}


if (!isset($_SESSION["reset_email"]) || !isset($_SESSION["reset_step"])) {
    clearResetSession();
    $_SESSION["reset_step"] = "email";

    goBack($returnUrl);
}

$email = $_SESSION["reset_email"];


if ($step == "resend" && $_SESSION["reset_step"] == "code") {

    $result = requestCode($email);

    if ($result["error"] != "") {
        $_SESSION["reset_errors"] = ["code" => $result["error"]];
        goBack($returnUrl);
    }

    $_SESSION["reset_show_code"] = $result["show_code"];
    $_SESSION["reset_message"] = "A new 6-digit code was sent to " . maskEmail($email) . ". Your old code will no longer work.";

    goBack($returnUrl);
}


if ($step == "code" && $_SESSION["reset_step"] == "code") {

    $code = getPostText("code");
    $maskedEmail = maskEmail($email);

    if ($code == "") {
        $_SESSION["reset_errors"] = ["code" => "Please enter the 6-digit verification code we sent to " . $maskedEmail . "."];
        goBack($returnUrl);
    }

    if (!preg_match("/^[0-9]{6}$/", $code)) {
        $_SESSION["reset_errors"] = ["code" => "The code must be exactly 6 digits and use numbers only. Please check the email we sent to " . $maskedEmail . " and try again."];
        goBack($returnUrl);
    }

    $connection = openResetConnection($email);

    if ($connection === false) {
        $_SESSION["reset_errors"] = ["code" => "We are having trouble connecting to our system right now. Please try again in a few minutes."];
        goBack($returnUrl);
    }

    $request = getResetRequest($connection, $email);

    if ($request == null) {
        $_SESSION["reset_errors"] = ["code" => "This code is no longer valid. Please tap Resend code to get a new one."];
        goBack($returnUrl);
    }

    if ((int) $request["attempts"] >= RESET_MAX_ATTEMPTS) {
        deleteResetRequests($connection, $email);
        clearResetSession();

        $_SESSION["reset_step"] = "email";
        $_SESSION["reset_email"] = $email;
        $_SESSION["reset_errors"] = ["email" => "Too many incorrect attempts. For your security, that code was cancelled. Please send yourself a new code to continue."];
        goBack($returnUrl);
    }

    if (strtotime($request["expires_at"]) < time()) {
        $_SESSION["reset_errors"] = ["code" => "This code has expired. Codes are only valid for " . RESET_CODE_MINUTES . " minutes. Please tap Resend code to get a new one."];
        goBack($returnUrl);
    }

    if (!password_verify($code, $request["code_hash"])) {
        addResetAttempt($connection, $email);

        $attemptsUsed = (int) $request["attempts"] + 1;
        $triesLeft = RESET_MAX_ATTEMPTS - $attemptsUsed;

        if ($triesLeft <= 0) {
            deleteResetRequests($connection, $email);
            clearResetSession();

            $_SESSION["reset_step"] = "email";
            $_SESSION["reset_email"] = $email;
            $_SESSION["reset_errors"] = ["email" => "Too many incorrect attempts. For your security, that code was cancelled. Please send yourself a new code to continue."];
            goBack($returnUrl);
        }

        $_SESSION["reset_errors"] = ["code" => "Incorrect code. Please check the code in your email and try again. You have " . $triesLeft . " " . getPlural($triesLeft, "attempt") . " left."];
        goBack($returnUrl);
    }

    $_SESSION["reset_step"] = "password";
    $_SESSION["reset_verified"] = true;
    unset($_SESSION["reset_show_code"]);

    goBack($returnUrl);
}


if ($step == "password" && $_SESSION["reset_step"] == "password" && isset($_SESSION["reset_verified"])) {

    $newPassword = getPostPassword("new_password");
    $confirmPassword = getPostPassword("confirm_password");

    $errors = [];

    if ($newPassword == "") {
        $errors["new_password"] = "Please enter your new password.";
    } else if (strlen($newPassword) < 8) {
        $errors["new_password"] = "Your new password is too short. Please use at least 8 characters.";
    }

    if ($confirmPassword == "") {
        $errors["confirm_password"] = "Please type your new password again to confirm it.";
    } else if ($confirmPassword != $newPassword) {
        $errors["confirm_password"] = "The passwords do not match. Please make sure both fields have the same password.";
    }

    if (count($errors) > 0) {
        $_SESSION["reset_errors"] = $errors;
        goBack($returnUrl);
    }

    $connection = openResetConnection($email);

    if ($connection === false) {
        $_SESSION["reset_errors"] = ["general" => "We are having trouble connecting to our system right now. Please try again in a few minutes."];
        goBack($returnUrl);
    }

    $isTest = false;

    if ($connection == null) {
        $isTest = true;
    } else {
        $user = getUserByEmail($connection, $email);

        if ($user == null) {
            clearResetSession();
            $_SESSION["reset_step"] = "email";
            $_SESSION["reset_errors"] = ["email" => "We could not find an account with that email address. Please check it and try again."];
            goBack($returnUrl);
        }

        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $isSaved = updateUserPassword($connection, $user["id"], $newPasswordHash);

        if (!$isSaved) {
            $_SESSION["reset_errors"] = ["general" => "We could not save your new password right now. Please try again in a moment."];
            goBack($returnUrl);
        }
    }

    deleteResetRequests($connection, $email);
    clearResetSession();

    $_SESSION["reset_step"] = "done";
    $_SESSION["reset_done_test"] = $isTest;

    goBack($returnUrl);
}


clearResetSession();
$_SESSION["reset_step"] = "email";

goBack($returnUrl);
