<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();

include __DIR__ . "/../settings/app-settings.php";
include_once __DIR__ . "/../database-queries/user-queries.php";

$homePage = BASE_URL . "/frontend/pages/home.php";


function getReturnUrl($homePage) {
    $url = "";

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


$returnUrl = getReturnUrl($homePage);

if (GOOGLE_CLIENT_ID == "" || GOOGLE_CLIENT_SECRET == "") {

    if (TEST_ACCOUNT_ENABLED) {
        session_regenerate_id(true);

        $_SESSION["user_id"] = TEST_ACCOUNT_ID;
        $_SESSION["user_name"] = "Test";
        $_SESSION["role"] = "volunteer";
        $_SESSION["is_test_account"] = true;
        $_SESSION["test_has_applications"] = TEST_ACCOUNT_HAS_APPLICATIONS;
        $_SESSION["profile_image"] = getRandomProfileImage();
        unset($_SESSION["test_user_profile"]);

        header("Location: " . $returnUrl);
        exit;
    }

    $_SESSION["auth_errors"] = ["email" => "Google sign-in is not set up yet. Please use your email and password."];
    $_SESSION["auth_mode"] = "login";

    header("Location: " . $returnUrl);
    exit;
}

$state = bin2hex(random_bytes(16));

$_SESSION["google_state"] = $state;
$_SESSION["google_return_url"] = $returnUrl;

$query = http_build_query([
    "client_id" => GOOGLE_CLIENT_ID,
    "redirect_uri" => GOOGLE_REDIRECT_URI,
    "response_type" => "code",
    "scope" => "openid email profile",
    "state" => $state,
    "prompt" => "select_account"
]);

header("Location: https://accounts.google.com/o/oauth2/v2/auth?" . $query);
exit;
