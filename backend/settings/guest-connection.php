<?php
include_once __DIR__ . "/app-settings.php";

if (!isset($_SESSION["user_id"]) && TEST_ACCOUNT_ENABLED) {
    $connection = null;
} else {
    include __DIR__ . "/connection-with-test-mode.php";
}