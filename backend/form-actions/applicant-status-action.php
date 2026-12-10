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
$decision = getPostText("decision");
$returnOpportunity = (int) getPostText("opportunity");
$returnStatus = getPostText("status");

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

if ($decision != "approve" && $decision != "decline") {
    header("Location: " . $returnPage);
    exit;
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

$newStatus = "approved";

if ($decision == "decline") {
    $newStatus = "declined";
}

$isChanged = updateApplicationDecision($connection, $organization["id"], $recordId, $newStatus);

if (!$isChanged) {
    $_SESSION["volunteer_message"] = [
        "type" => "error",
        "text" => "This registration was already reviewed."
    ];

    header("Location: " . $returnPage);
    exit;
}

$volunteerId = getApplicationUserId($connection, $recordId);

if ($volunteerId > 0 && $decision == "approve") {
    createNotification($connection, $volunteerId, "approved", "Registration approved", "Your registration for " . $opportunity["title"] . " was approved.");
}

if ($volunteerId > 0 && $decision == "decline") {
    createNotification($connection, $volunteerId, "declined", "Registration declined", "Your registration for " . $opportunity["title"] . " was declined.");
}

$_SESSION["volunteer_message"] = [
    "type" => "success",
    "text" => "Registration " . $newStatus . "."
];

header("Location: " . $returnPage);
exit;
