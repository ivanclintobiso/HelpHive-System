<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();

include __DIR__ . "/../settings/app-settings.php";

$sentToken = "";

if (isset($_GET["csrf_token"]) && !is_array($_GET["csrf_token"])) {
    $sentToken = $_GET["csrf_token"];
}

if (isset($_SESSION["csrf_token"]) && $sentToken != "" && hash_equals($_SESSION["csrf_token"], $sentToken)) {
    session_destroy();
}

header("Location: " . BASE_URL . "/frontend/pages/home.php");
exit;