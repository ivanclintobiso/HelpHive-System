<?php
mysqli_report(MYSQLI_REPORT_OFF);

$connection = @new mysqli("localhost", "root", "", "helphive");
$connectionFailed = false;

if ($connection->connect_error) {
    $connectionFailed = true;

    if (!isset($keepGoingOnFailure)) {
        showErrorPage("database", "Database connection failed: " . $connection->connect_error, __FILE__, __LINE__);
    }
}
