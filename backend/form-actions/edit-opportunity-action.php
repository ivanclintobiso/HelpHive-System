<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include __DIR__ . "/../access-control/organization-required.php";
stopIfCsrfInvalid();

$managePage = BASE_URL . "/frontend/pages/organization/my-organization.php";
$editPage = BASE_URL . "/frontend/pages/organization/edit-opportunity.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $managePage);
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

function getPostList($name) {
    if (!isset($_POST[$name])) {
        return [];
    }

    if (!is_array($_POST[$name])) {
        return [];
    }

    return $_POST[$name];
}

function isValidDate($text) {
    if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $text)) {
        return false;
    }

    $parts = explode("-", $text);

    return checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
}

function isValidTime($text) {
    if (!preg_match("/^[0-9]{2}:[0-9]{2}$/", $text)) {
        return false;
    }

    $parts = explode(":", $text);

    if ((int) $parts[0] > 23 || (int) $parts[1] > 59) {
        return false;
    }

    return true;
}


$opportunityId = (int) getPostText("opportunity_id");
$existingOpportunity = getOrganizationOpportunity($connection, $organization["id"], $opportunityId);

if ($existingOpportunity == null || $existingOpportunity["status"] != "published") {
    header("Location: " . $managePage);
    exit;
}

$errorPage = $editPage . "?id=" . $opportunityId;


$locationTypes = ["On-site", "Remote"];
$validGoodFor = ["students", "beginners", "groups", "individuals"];
$validDurations = ["one-day", "few-days", "ongoing"];
$allowedImageTypes = ["jpg", "jpeg", "png"];

$title = getPostText("title");
$causes = getPostList("cause");
$shortDescription = getPostText("short_description");
$about = getPostText("about");
$whatYoullDo = getPostText("what_youll_do");
$activityDate = getPostText("activity_date");
$locationType = getPostText("location_type");
$startTime = getPostText("start_time");
$endTime = getPostText("end_time");
$location = getPostText("location");
$volunteersNeeded = (int) getPostText("volunteers_needed");
$goodFor = getPostList("good_for");
$duration = getPostText("duration");
$skills = getPostList("skills");
$requirements = getPostText("requirements");
$instructions = getPostText("instructions");


$errors = [];

if ($title == "") {
    $errors["title"] = "Please enter the opportunity title.";
}

if (strlen($title) > 150) {
    $errors["title"] = "The title must be 150 characters or less.";
}

if (count($causes) == 0) {
    $errors["cause"] = "Please choose at least one cause area.";
}

foreach ($causes as $cause) {
    if (!isset($causeOptions[$cause])) {
        $errors["cause"] = "One of the selected cause areas is not valid.";
    }
}

if ($shortDescription == "") {
    $errors["short_description"] = "Please enter a short description.";
}

if (strlen($shortDescription) > 255) {
    $errors["short_description"] = "The short description must be 255 characters or less.";
}

if ($about == "") {
    $errors["about"] = "Please tell volunteers about this opportunity.";
}

if ($whatYoullDo == "") {
    $errors["what_youll_do"] = "Please list what volunteers will do.";
}

if (!isValidDate($activityDate)) {
    $errors["activity_date"] = "Please choose the activity date.";
} elseif ($activityDate < date("Y-m-d") && $activityDate != $existingOpportunity["activity_date"]) {
    $errors["activity_date"] = "The activity date cannot be in the past.";
}

if ($locationType == "") {
    $errors["location_type"] = "Please choose a location type.";
} elseif (!in_array($locationType, $locationTypes)) {
    $errors["location_type"] = "Please choose a valid location type.";
}

if (!isValidTime($startTime)) {
    $errors["start_time"] = "Please enter the start time.";
}

if (!isValidTime($endTime)) {
    $errors["end_time"] = "Please enter the end time.";
}

if (isValidTime($startTime) && isValidTime($endTime) && $endTime <= $startTime) {
    $errors["end_time"] = "The end time must be later than the start time.";
}

if ($location == "") {
    $errors["location"] = "Please enter the activity location.";
}

if ($volunteersNeeded < 1) {
    $errors["volunteers_needed"] = "Please enter how many volunteers you need.";
}

if (count($goodFor) == 0) {
    $errors["good_for"] = "Please choose at least one Good For option.";
}

if ($requirements == "") {
    $errors["requirements"] = "Please enter the requirements.";
}

if ($instructions == "") {
    $errors["instructions"] = "Please enter the additional instructions.";
}

foreach ($skills as $skill) {
    if (!isset($skillOptions[$skill])) {
        $errors["skills"] = "One of the selected skills is not valid.";
    }
}

if (strlen($requirements) > 255) {
    $errors["requirements"] = "The requirements must be 255 characters or less.";
}

foreach ($goodFor as $value) {
    if (!in_array($value, $validGoodFor)) {
        $errors["good_for"] = "One of the selected Good For options is not valid.";
    }
}

if ($duration == "") {
    $errors["duration"] = "Please choose the duration.";
} else if (!in_array($duration, $validDurations)) {
    $errors["duration"] = "Please choose a valid duration.";
}


$imageIsReady = false;
$imageExtension = "";

if (isset($_FILES["image"]) && $_FILES["image"]["error"] != UPLOAD_ERR_NO_FILE) {
    if ($_FILES["image"]["error"] != UPLOAD_ERR_OK) {
        $errors["image"] = "The image could not be uploaded. Please try again.";
    } else {
        $imageExtension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if (!in_array($imageExtension, $allowedImageTypes)) {
            $errors["image"] = "The image must be a JPG or PNG file.";
        } elseif ($_FILES["image"]["size"] > 2 * 1024 * 1024) {
            $errors["image"] = "The image must be 2 MB or smaller.";
        } else {
            $imageIsReady = true;
        }
    }
}


if (!$imageIsReady && !isset($errors["image"])) {
    if ($existingOpportunity["image"] == "") {
        $errors["image"] = "Please upload an opportunity image.";
    }
}

if (count($errors) > 0) {
    $_SESSION["edit_opportunity_errors"] = $errors;
    $_SESSION["edit_opportunity_old"] = $_POST;

    header("Location: " . $errorPage);
    exit;
}


$imageFileName = $existingOpportunity["image"];

if ($imageIsReady) {
    $uploadFolder = __DIR__ . "/../../frontend/assets/uploads/opportunities/";

    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0777, true);
    }

    $imageFileName = uniqid() . "." . $imageExtension;
    move_uploaded_file($_FILES["image"]["tmp_name"], $uploadFolder . $imageFileName);
}

$startTime = $startTime . ":00";
$endTime = $endTime . ":00";

$updatedOpportunity = [
    "image" => $imageFileName,
    "title" => $title,
    "cause" => implode(",", $causes),
    "short_description" => $shortDescription,
    "about" => $about,
    "what_youll_do" => $whatYoullDo,
    "activity_date" => $activityDate,
    "location_type" => $locationType,
    "start_time" => $startTime,
    "end_time" => $endTime,
    "location" => $location,
    "volunteers_needed" => $volunteersNeeded,
    "good_for" => implode(",", $goodFor),
    "duration" => $duration,
    "skills" => implode(",", $skills),
    "requirements" => $requirements,
    "instructions" => $instructions,
    "status" => "published"
];

$isUpdated = updateOrganizationOpportunity($connection, $organization["id"], $opportunityId, $updatedOpportunity);

if ($isUpdated) {
    unset($_SESSION["edit_opportunity_errors"]);
    unset($_SESSION["edit_opportunity_old"]);

    $_SESSION["organization_popup"] = "opportunity_updated";

    header("Location: " . $managePage);
    exit;
}

$_SESSION["edit_opportunity_errors"] = ["general" => "Something went wrong while saving. Please try again."];
$_SESSION["edit_opportunity_old"] = $_POST;

header("Location: " . $errorPage);
exit;