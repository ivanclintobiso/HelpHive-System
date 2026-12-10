<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();
stopIfCsrfInvalid();

include __DIR__ . "/../settings/app-settings.php";

$applicationsPage = BASE_URL . "/frontend/pages/volunteer/my-applications.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/frontend/pages/home.php?auth=login");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $applicationsPage);
    exit;
}

include __DIR__ . "/../settings/connection-with-test-mode.php";
include __DIR__ . "/../database-queries/registration-queries.php";
include __DIR__ . "/../database-queries/notification-queries.php";


function getPostText($name) {
    if (!isset($_POST[$name])) {
        return "";
    }

    if (is_array($_POST[$name])) {
        return "";
    }

    return trim($_POST[$name]);
}


$applicationId = (int) getPostText("application_id");
$reason = getPostText("reason");

if ($reason == "") {
    $_SESSION["application_message"] = [
        "type" => "error",
        "text" => "Please tell the organizer what needs to be corrected."
    ];

    header("Location: " . $applicationsPage);
    exit;
}

if (strlen($reason) < 10) {
    $_SESSION["application_message"] = [
        "type" => "error",
        "text" => "Please write at least 10 characters."
    ];

    header("Location: " . $applicationsPage);
    exit;
}

if (strlen($reason) > 255) {
    $_SESSION["application_message"] = [
        "type" => "error",
        "text" => "The reason must be 255 characters or less."
    ];

    header("Location: " . $applicationsPage);
    exit;
}

$request = requestHoursCorrection($connection, $_SESSION["user_id"], $applicationId, $reason);

if ($request == null) {
    $_SESSION["application_message"] = [
        "type" => "error",
        "text" => "The correction request could not be sent."
    ];

    header("Location: " . $applicationsPage);
    exit;
}

createNotification($connection, $request["owner_id"], "correction_request", "Hours correction requested", "A volunteer asked for a correction on " . $request["title"] . ".");

$_SESSION["application_message"] = [
    "type" => "success",
    "text" => "Your correction request was sent to the organization."
];

header("Location: " . $applicationsPage);
exit;
