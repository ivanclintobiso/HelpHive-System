<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include __DIR__ . "/../access-control/organization-required.php";

$managePage = BASE_URL . "/frontend/pages/organization/my-organization.php";
$editPage = BASE_URL . "/frontend/pages/organization/edit-organization.php";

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


$organizationTypes = [
    "Nonprofit Organization",
    "Community Group",
    "School / Educational Institution",
    "Government Organization",
    "Other"
];

$validCauses = ["environment", "education", "community", "animal"];


$organizationName = getPostText("organization_name");
$organizationType = getPostText("organization_type");
$about = getPostText("about");
$cityProvince = getPostText("city_province");
$streetAddress = getPostText("street_address");
$email = getPostText("email");
$contactNumber = getPostText("contact_number");
$website = getPostText("website");
$contactName = getPostText("contact_name");
$position = getPostText("position");

$causeAreas = [];

if (isset($_POST["cause_areas"]) && is_array($_POST["cause_areas"])) {
    $causeAreas = $_POST["cause_areas"];
}

$old = [
    "organization_name" => $organizationName,
    "organization_type" => $organizationType,
    "about" => $about,
    "cause_areas" => $causeAreas,
    "city_province" => $cityProvince,
    "street_address" => $streetAddress,
    "email" => $email,
    "contact_number" => $contactNumber,
    "website" => $website,
    "contact_name" => $contactName,
    "position" => $position
];


$errors = [];

if ($organizationName == "") {
    $errors["organization_name"] = "Organization name is required.";
}

if (!in_array($organizationType, $organizationTypes)) {
    $errors["organization_type"] = "Please choose an organization type.";
}

if ($about == "") {
    $errors["about"] = "Please tell us about your organization.";
}

if (count($causeAreas) == 0) {
    $errors["cause_areas"] = "Please select at least one cause area.";
}

foreach ($causeAreas as $cause) {
    if (!in_array($cause, $validCauses)) {
        $errors["cause_areas"] = "One of the selected cause areas is not valid.";
        break;
    }
}

if ($cityProvince == "") {
    $errors["city_province"] = "City / Province is required.";
}

if ($email == "") {
    $errors["email"] = "Organization email is required.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid organization email.";
}

if ($contactNumber != "") {
    $digitsOnly = preg_replace("/[^0-9]/", "", $contactNumber);

    if (preg_match('/[^0-9+() -]/', $contactNumber)) {
        $errors["contact_number"] = "Contact number can only have numbers, spaces, +, - and ( ).";
    } else if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
        $errors["contact_number"] = "Please enter a valid contact number.";
    }
}

if ($website != "") {
    if (!filter_var($website, FILTER_VALIDATE_URL)) {
        $errors["website"] = "Please enter a valid website link, for example https://example.org.";
    }
}

if ($contactName == "") {
    $errors["contact_name"] = "Contact person's full name is required.";
}

if ($position == "") {
    $errors["position"] = "Position / Role is required.";
}


$hasNewLogo = false;
$logoExtension = "";

if (isset($_FILES["logo"]) && $_FILES["logo"]["error"] != UPLOAD_ERR_NO_FILE) {

    if ($_FILES["logo"]["error"] != UPLOAD_ERR_OK) {
        $errors["logo"] = "The logo could not be uploaded. Please try again.";
    } else {
        $hasNewLogo = true;
        $logoExtension = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));

        if ($logoExtension != "jpg" && $logoExtension != "jpeg" && $logoExtension != "png") {
            $errors["logo"] = "The logo must be a JPG or PNG image.";
        }

        if ($_FILES["logo"]["size"] > 2 * 1024 * 1024) {
            $errors["logo"] = "The logo must be 2 MB or smaller.";
        }
    }
}


if (count($errors) > 0) {
    $_SESSION["edit_organization_errors"] = $errors;
    $_SESSION["edit_organization_old"] = $old;

    header("Location: " . $editPage);
    exit;
}


$logoFileName = "";

if (isset($organization["logo"])) {
    $logoFileName = $organization["logo"];
}

if ($hasNewLogo) {
    $uploadFolder = __DIR__ . "/../../frontend/assets/uploads/logos/";

    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0777, true);
    }

    $logoFileName = uniqid() . "." . $logoExtension;
    move_uploaded_file($_FILES["logo"]["tmp_name"], $uploadFolder . $logoFileName);
}


$updatedOrganization = [
    "logo" => $logoFileName,
    "organization_name" => $organizationName,
    "organization_type" => $organizationType,
    "about" => $about,
    "cause_areas" => implode(",", $causeAreas),
    "city_province" => $cityProvince,
    "street_address" => $streetAddress,
    "email" => $email,
    "contact_number" => $contactNumber,
    "website" => $website,
    "contact_name" => $contactName,
    "position_role" => $position
];

$isUpdated = updateOrganization($connection, $organization["id"], $updatedOrganization);

if ($isUpdated) {
    $_SESSION["organization_message"] = "Your organization details were updated successfully.";

    header("Location: " . $managePage);
    exit;
}

$_SESSION["edit_organization_errors"] = ["general" => "Something went wrong while saving. Please try again."];
$_SESSION["edit_organization_old"] = $old;

header("Location: " . $editPage);
exit;
