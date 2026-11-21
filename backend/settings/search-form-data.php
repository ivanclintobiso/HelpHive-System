<?php
function safe($text) {
    return htmlspecialchars($text);
}

function getListFromUrl($name) {
    if (!isset($_GET[$name])) {
        return [];
    }

    if (is_array($_GET[$name])) {
        return $_GET[$name];
    }

    return [$_GET[$name]];
}

function getTextFromUrl($name, $defaultValue) {
    if (!isset($_GET[$name])) {
        return $defaultValue;
    }

    if (is_array($_GET[$name])) {
        return $defaultValue;
    }

    return trim($_GET[$name]);
}

function isChecked($value, $selectedList) {
    if (in_array($value, $selectedList)) {
        return "checked";
    }

    return "";
}

function getChipClass($selectedList) {
    if (count($selectedList) > 0) {
        return "has-selection";
    }

    return "";
}

function getFilterLabel($defaultLabel, $options, $selectedList) {
    if (count($selectedList) == 0) {
        return $defaultLabel;
    }

    $firstValue = $selectedList[0];
    $label = $firstValue;

    if (isset($options[$firstValue])) {
        $label = $options[$firstValue];
    }

    if (count($selectedList) > 1) {
        $label = $label . " +" . (count($selectedList) - 1);
    }

    return $label;
}


$locationTypeOptions = [
    "On-site" => "On-site",
    "Remote" => "Remote"
];

$causeOptions = [
    "environment" => "Environment",
    "animal" => "Animal Welfare",
    "community" => "Community Support",
    "education" => "Education"
];

$goodForOptions = [
    "groups" => "Groups",
    "beginners" => "Beginners",
    "students" => "Students",
    "individuals" => "Individuals"
];

$durationOptions = [
    "one-day" => "One day",
    "few-days" => "A few days",
    "ongoing" => "Ongoing"
];

$skillOptions = [
    "Animal Care" => "Animal Care",
    "Communication" => "Communication",
    "Digital Design" => "Digital Design",
    "Physical Work" => "Physical Work",
    "Teaching" => "Teaching"
];


$defaultLocation = "";

if (isset($_SESSION["user_id"])) {
    $userProfile = getUserProfile($connection, $_SESSION["user_id"]);

    if ($userProfile != null) {
        $defaultLocation = $userProfile["location"];
    }
}


$keyword = getTextFromUrl("keyword", "");
$location = getTextFromUrl("location", $defaultLocation);
$fromDate = getTextFromUrl("date", "");

$selectedLocationTypes = getListFromUrl("location_type");
$selectedCauses = getListFromUrl("cause");
$selectedGoodFor = getListFromUrl("good_for");
$selectedDurations = getListFromUrl("duration");
$selectedSkills = getListFromUrl("skill");

$locationTypeLabel = getFilterLabel("Location Type", $locationTypeOptions, $selectedLocationTypes);
$causeLabel = getFilterLabel("Cause Areas", $causeOptions, $selectedCauses);
$goodForLabel = getFilterLabel("Good For", $goodForOptions, $selectedGoodFor);
$durationLabel = getFilterLabel("Duration", $durationOptions, $selectedDurations);
$skillLabel = getFilterLabel("Skills", $skillOptions, $selectedSkills);

$dateLabel = "Date";
$dateClass = "";
if ($fromDate != "") {
    $dateLabel = date("M j, Y", strtotime($fromDate));
    $dateClass = "has-selection";
}

$hasFilters = false;

if (count($selectedLocationTypes) > 0 || count($selectedCauses) > 0 || count($selectedGoodFor) > 0) {
    $hasFilters = true;
}

if (count($selectedDurations) > 0 || count($selectedSkills) > 0 || $fromDate != "") {
    $hasFilters = true;
}

$filters = [
    "keyword" => $keyword,
    "location" => $location,
    "location_types" => $selectedLocationTypes,
    "causes" => $selectedCauses,
    "good_for" => $selectedGoodFor,
    "durations" => $selectedDurations,
    "from_date" => $fromDate,
    "skills" => $selectedSkills
];
