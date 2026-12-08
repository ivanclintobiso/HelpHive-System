<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();
stopIfCsrfInvalid();

include __DIR__ . "/../settings/app-settings.php";

$loginPage = BASE_URL . "/frontend/pages/home.php?auth=login";
$settingsPage = BASE_URL . "/frontend/pages/volunteer/account-settings.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . $loginPage);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $settingsPage);
    exit;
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


$currentPassword = getPostPassword("current_password");
$newPassword = getPostPassword("new_password");
$confirmPassword = getPostPassword("confirm_password");

$errors = [];

if ($currentPassword == "") {
    $errors["current_password"] = "Please enter your current password.";
}

if ($newPassword == "") {
    $errors["new_password"] = "Please enter a new password.";
} else if (strlen($newPassword) < 8) {
    $errors["new_password"] = "Your new password must be at least 8 characters.";
} else if ($newPassword == $currentPassword) {
    $errors["new_password"] = "Your new password must be different from your current password.";
}

if ($confirmPassword == "") {
    $errors["confirm_password"] = "Please confirm your new password.";
} else if ($confirmPassword != $newPassword) {
    $errors["confirm_password"] = "The new passwords do not match.";
}


$testPassword = "";
$isTestUser = false;

if (TEST_ACCOUNT_ENABLED) {
    if ($_SESSION["user_id"] == TEST_ACCOUNT_ID) {
        $isTestUser = true;
        $testPassword = TEST_ACCOUNT_PASSWORD;
    }

    if ($_SESSION["user_id"] == TEST_ADMIN_ID) {
        $isTestUser = true;
        $testPassword = TEST_ADMIN_PASSWORD;
    }

    if ($_SESSION["user_id"] == TEST_BANNED_ID) {
        $isTestUser = true;
        $testPassword = TEST_BANNED_PASSWORD;
    }
}


if (count($errors) == 0) {

    if ($isTestUser) {

        if ($currentPassword != $testPassword) {
            $errors["current_password"] = "Your current password is incorrect.";
        }

    } else {

        $keepGoingOnFailure = true;
        include __DIR__ . "/../settings/database-connection.php";
        include __DIR__ . "/../database-queries/user-queries.php";

        if ($connectionFailed) {
            $errors["general"] = "We could not reach the database right now. Please try again later.";
        } else {
            $user = getUserById($connection, $_SESSION["user_id"]);

            if ($user == null) {
                $errors["general"] = "We could not find your account.";
            } else if (!password_verify($currentPassword, $user["password"])) {
                $errors["current_password"] = "Your current password is incorrect.";
            } else {
                $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $isSaved = updateUserPassword($connection, $_SESSION["user_id"], $newPasswordHash);

                if (!$isSaved) {
                    $errors["general"] = "Something went wrong while saving. Please try again.";
                }
            }
        }

    }
}

if (count($errors) > 0) {
    $_SESSION["password_errors"] = $errors;

    header("Location: " . $settingsPage);
    exit;
}

$_SESSION["password_success"] = "Your password was changed successfully.";

header("Location: " . $settingsPage);
exit;
