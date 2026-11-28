<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include_once __DIR__ . "/../../backend/settings/app-settings.php";

$types = getErrorTypes();

$type = "not-found";

if (isset($_GET["type"]) && !is_array($_GET["type"]) && isset($types[$_GET["type"]])) {
    $type = $_GET["type"];
}

showErrorPage($type);
