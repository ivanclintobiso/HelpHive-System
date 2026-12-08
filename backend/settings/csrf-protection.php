<?php

function getCsrfToken() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}


function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(getCsrfToken()) . '">';
}


function getSentCsrfToken() {
    if (isset($_POST["csrf_token"]) && !is_array($_POST["csrf_token"])) {
        return $_POST["csrf_token"];
    }

    if (isset($_SERVER["HTTP_X_CSRF_TOKEN"])) {
        return $_SERVER["HTTP_X_CSRF_TOKEN"];
    }

    return "";
}


function isCsrfTokenValid() {
    if (!isset($_SESSION["csrf_token"])) {
        return false;
    }

    $sentToken = getSentCsrfToken();

    if ($sentToken == "") {
        return false;
    }

    return hash_equals($_SESSION["csrf_token"], $sentToken);
}


function stopIfCsrfInvalid() {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        return;
    }

    if (isCsrfTokenValid()) {
        return;
    }

    http_response_code(403);

    if (isset($_SERVER["HTTP_X_CSRF_TOKEN"])) {
        header("Content-Type: application/json");
        echo json_encode(["status" => "error"]);
        exit;
    }

    echo "<!DOCTYPE html>";
    echo "<html><head><title>HelpHive</title></head><body style=\"font-family: Arial, sans-serif; padding: 40px;\">";
    echo "<h2>This form could not be checked</h2>";
    echo "<p>Your session may have expired. Please go back, refresh the page, and try again.</p>";
    echo "<p><a href=\"javascript:history.back()\">Go back</a></p>";
    echo "</body></html>";
    exit;
}
