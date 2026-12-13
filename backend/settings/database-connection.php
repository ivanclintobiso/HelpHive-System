<?php
include_once __DIR__ . "/app-settings.php";

mysqli_report(MYSQLI_REPORT_OFF);

$connection = @new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
$connectionFailed = false;

if ($connection->connect_error) {
    $connectionFailed = true;

    if (!isset($keepGoingOnFailure)) {
        showErrorPage("database", "Database connection failed: " . $connection->connect_error, __FILE__, __LINE__);
    }
}

if (!$connectionFailed) {
    // Keep MySQL NOW()/CURRENT_TIMESTAMP on the same clock as PHP so
    // notification times and event dates line up.
    $connection->query("SET time_zone = '" . APP_DB_TIME_OFFSET . "'");
}
