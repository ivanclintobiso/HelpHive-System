<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include __DIR__ . "/../access-control/organization-required.php";
stopIfCsrfInvalid();
include __DIR__ . "/../database-queries/notification-queries.php";

$volunteersPage = BASE_URL . "/frontend/pages/organization/applicants.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $volunteersPage);
    exit;
}


function getPostText($name) {
    if (!isset($_POST[$name])) {
        return "";
    }

    if (is_array($_POST[$name])) {
        return "";
    }

    return trim($_POST[$name]);
}


$recordId = (int) getPostText("record_id");
$returnOpportunity = (int) getPostText("opportunity");
$returnStatus = getPostText("status");
$result = getPostText("result");
$confirmedHoursText = getPostText("confirmed_hours");
$organizerNotes = getPostText("organizer_notes");

$validStatuses = ["registered", "pending", "verified", "absent"];

$returnQuery = [];

if ($returnOpportunity > 0) {
    $returnQuery["opportunity"] = $returnOpportunity;
}

if (in_array($returnStatus, $validStatuses)) {
    $returnQuery["status"] = $returnStatus;
}

$returnPage = $volunteersPage;

if (count($returnQuery) > 0) {
    $returnPage = $volunteersPage . "?" . http_build_query($returnQuery);
}


$records = getOrganizationVolunteerRecords($connection, $organization["id"]);

$selectedRecord = null;

foreach ($records as $record) {
    if ($record["id"] == $recordId) {
        $selectedRecord = $record;
    }
}

if ($selectedRecord == null) {
    header("Location: " . $returnPage);
    exit;
}

$opportunity = getOrganizationOpportunity($connection, $organization["id"], $selectedRecord["opportunity_id"]);

if ($opportunity == null) {
    header("Location: " . $returnPage);
    exit;
}

if (!in_array($result, ["present", "absent", "excused", "keep"])) {
    header("Location: " . $returnPage);
    exit;
}

$volunteerId = getApplicationUserId($connection, $recordId);

if ($result == "keep") {
    $isCleared = clearCorrectionRequest($connection, $organization["id"], $recordId);

    if (!$isCleared) {
        $_SESSION["volunteer_message"] = [
            "type" => "error",
            "text" => "This record has no correction request."
        ];

        header("Location: " . $returnPage);
        exit;
    }

    if ($volunteerId > 0) {
        createNotification($connection, $volunteerId, "correction_reviewed", "Correction request reviewed", "The organization reviewed your correction request for " . $opportunity["title"] . " and kept the record as it is.");
    }

    $_SESSION["volunteer_message"] = [
        "type" => "success",
        "text" => "Correction request closed. The record was kept."
    ];

    header("Location: " . $returnPage);
    exit;
}

if (!isReadyForVerification($selectedRecord)) {
    $_SESSION["volunteer_message"] = [
        "type" => "error",
        "text" => "Attendance can only be recorded for approved volunteers on or after the activity date."
    ];

    header("Location: " . $returnPage);
    exit;
}

$hours = 0;

if ($result == "present") {
    $hours = getExpectedHours($opportunity);

    if ($confirmedHoursText != "") {
        if (!is_numeric($confirmedHoursText) || $confirmedHoursText < 0.5 || $confirmedHoursText > 24) {
            $_SESSION["volunteer_message"] = [
                "type" => "error",
                "text" => "Confirmed hours must be a number between 0.5 and 24."
            ];

            header("Location: " . $returnPage);
            exit;
        }

        $hours = round((float) $confirmedHoursText, 1);
    }
}

if (strlen($organizerNotes) > 255) {
    $organizerNotes = substr($organizerNotes, 0, 255);
}

$isSaved = saveAttendance($connection, $organization["id"], $recordId, $result, $hours, $organizerNotes);

if (!$isSaved) {
    $_SESSION["volunteer_message"] = [
        "type" => "error",
        "text" => "The attendance could not be saved. It may already be recorded."
    ];

    header("Location: " . $returnPage);
    exit;
}

if ($volunteerId > 0 && $result == "present") {
    createNotification($connection, $volunteerId, "hours_verified", "Volunteer hours verified", "Your " . formatHours($hours) . " for " . $opportunity["title"] . " have been verified.");
}

if ($volunteerId > 0 && $result == "absent") {
    createNotification($connection, $volunteerId, "absent", "Marked absent", "You were marked absent for " . $opportunity["title"] . ". If this is a mistake, you can request a correction in My Applications.");
}

if ($volunteerId > 0 && $result == "excused") {
    createNotification($connection, $volunteerId, "excused", "Marked excused", "The organization marked you as excused for " . $opportunity["title"] . ". No hours were recorded. If this is a mistake, you can request a correction in My Applications.");
}

$_SESSION["volunteer_message"] = [
    "type" => "success",
    "text" => "Attendance and hours saved."
];

header("Location: " . $returnPage);
exit;
