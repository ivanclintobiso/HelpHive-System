<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
session_start();

include __DIR__ . "/../settings/app-settings.php";

$searchPage = BASE_URL . "/frontend/pages/search.php";
$submittedPage = BASE_URL . "/frontend/pages/volunteer/registration-submitted.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/frontend/pages/home.php?auth=login");
    exit;
}

if (isset($_SESSION["is_banned"]) && $_SESSION["is_banned"] == true) {
    header("Location: " . $searchPage);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $searchPage);
    exit;
}

include __DIR__ . "/../settings/connection-with-test-mode.php";
include __DIR__ . "/../database-queries/registration-queries.php";


function getPostText($name) {
    if (!isset($_POST[$name])) {
        return "";
    }

    if (is_array($_POST[$name])) {
        return "";
    }

    return trim($_POST[$name]);
}


$opportunityId = (int) getPostText("opportunity_id");
$contactNumber = getPostText("contact_number");
$reason = getPostText("reason");
$notes = getPostText("notes");
$confirmAttend = getPostText("confirm_attend");
$agreeRules = getPostText("agree_rules");

$formPage = BASE_URL . "/frontend/pages/volunteer/register-activity.php?id=" . $opportunityId;

$opportunity = getOpportunityDetails($connection, $opportunityId);

if ($opportunity == null) {
    header("Location: " . $formPage);
    exit;
}

$existingApplication = findMyApplication($connection, $_SESSION["user_id"], $opportunityId);

if ($existingApplication != null) {
    header("Location: " . $formPage);
    exit;
}


$errors = [];

if ($contactNumber == "") {
    $errors["contact_number"] = "Please enter your contact number.";
} else {
    $digitsOnly = preg_replace("/[^0-9]/", "", $contactNumber);

    if (preg_match('/[^0-9+() -]/', $contactNumber)) {
        $errors["contact_number"] = "Contact number can only have numbers, spaces, +, - and ( ).";
    } else if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
        $errors["contact_number"] = "Please enter a valid contact number.";
    }
}

if ($reason == "") {
    $errors["reason"] = "Please tell the organizer why you would like to volunteer.";
} else if (strlen($reason) < 10) {
    $errors["reason"] = "Please write at least 10 characters.";
} else if (strlen($reason) > 500) {
    $errors["reason"] = "Please keep this under 500 characters.";
}

if ($notes == "") {
    $errors["notes"] = "Please write a question or message for the organizer.";
} else if (strlen($notes) > 500) {
    $errors["notes"] = "Please keep this under 500 characters.";
}

if ($confirmAttend != "yes") {
    $errors["confirm_attend"] = "Please confirm that you can attend the activity.";
}

if ($agreeRules != "yes") {
    $errors["agree_rules"] = "Please agree to follow the organizer's instructions.";
}


if (count($errors) > 0) {
    $_SESSION["activity_errors"] = $errors;

    $_SESSION["activity_old"] = [
        "contact_number" => $contactNumber,
        "reason" => $reason,
        "notes" => $notes
    ];

    if ($confirmAttend == "yes") {
        $_SESSION["activity_old"]["confirm_attend"] = "yes";
    }

    if ($agreeRules == "yes") {
        $_SESSION["activity_old"]["agree_rules"] = "yes";
    }

    header("Location: " . $formPage);
    exit;
}


$application = [
    "opportunity_id" => $opportunityId,
    "contact_number" => $contactNumber,
    "reason" => $reason,
    "notes" => $notes
];

$isSaved = saveApplication($connection, $_SESSION["user_id"], $application);

if (!$isSaved) {
    $_SESSION["activity_errors"] = ["general" => "Something went wrong. Please try again."];

    header("Location: " . $formPage);
    exit;
}

header("Location: " . $submittedPage . "?id=" . $opportunityId);
exit;
