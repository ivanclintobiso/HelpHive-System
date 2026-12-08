<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageTitle = "Edit Organization Details";
$pageCss = "edit-organization";
$extraCss = ["image-preview"];

$emptyHeading = "No organization yet";
$emptyMessage = "You need to register an organization before you can edit its details.";

include __DIR__ . "/../../../backend/access-control/organization-required.php";

$managePage = BASE_URL . "/frontend/pages/organization/my-organization.php";


function savedValue($organization, $name) {
    if (!isset($organization[$name])) {
        return "";
    }

    return $organization[$name];
}

function formValue($form, $name) {
    if (!isset($form[$name])) {
        return "";
    }

    if (is_array($form[$name])) {
        return "";
    }

    return safe($form[$name]);
}

function errorText($errors, $name) {
    if (isset($errors[$name])) {
        return safe($errors[$name]);
    }

    return "";
}

function errorClass($errors, $name) {
    if (isset($errors[$name])) {
        return "input-error";
    }

    return "";
}


$errors = [];

if (isset($_SESSION["edit_organization_errors"])) {
    $errors = $_SESSION["edit_organization_errors"];
    unset($_SESSION["edit_organization_errors"]);
}

$old = [];

if (isset($_SESSION["edit_organization_old"])) {
    $old = $_SESSION["edit_organization_old"];
    unset($_SESSION["edit_organization_old"]);
}


$form = [];
$selectedCauses = [];

if (count($old) > 0) {
    $form = $old;

    if (isset($old["cause_areas"]) && is_array($old["cause_areas"])) {
        $selectedCauses = $old["cause_areas"];
    }
} else {
    $form = [
        "organization_name" => savedValue($organization, "organization_name"),
        "organization_type" => savedValue($organization, "organization_type"),
        "about" => savedValue($organization, "about"),
        "city_province" => savedValue($organization, "city_province"),
        "street_address" => savedValue($organization, "street_address"),
        "email" => savedValue($organization, "email"),
        "contact_number" => savedValue($organization, "contact_number"),
        "website" => savedValue($organization, "website"),
        "contact_name" => savedValue($organization, "contact_name"),
        "position" => savedValue($organization, "position_role")
    ];

    $selectedCauses = explode(",", savedValue($organization, "cause_areas"));
}

$selectedType = "";

if (isset($form["organization_type"])) {
    $selectedType = $form["organization_type"];
}

$organizationTypes = [
    "Nonprofit Organization",
    "Community Group",
    "School / Educational Institution",
    "Government Organization",
    "Other"
];

$currentLogo = savedValue($organization, "logo");

include __DIR__ . "/../../components/header.php";
?>

<main class="edit-section">

    <div class="edit-container">

        <div class="edit-top">
            <a href="<?php echo $managePage; ?>" class="edit-back">
                <i class="fa-solid fa-chevron-left"></i>
                Back to My Organization
            </a>

            <span class="edit-label">Edit Organization Details</span>
        </div>

        <div class="edit-card">

            <?php if (isset($errors["general"])) { ?>
                <div class="edit-errors">
                    <p><?php echo safe($errors["general"]); ?></p>
                </div>
            <?php } ?>

            <form action="<?php echo BASE_URL; ?>/backend/form-actions/edit-organization-action.php"
                  method="post"
                  enctype="multipart/form-data"
                  novalidate>
                <?php echo csrfField(); ?>

                <h2 class="edit-section-title edit-first-title">Organization Information</h2>

                <div class="edit-field">
                    <span class="edit-field-label">Organization Logo</span>

                    <label class="edit-upload <?php if ($currentLogo != "") { echo "has-preview"; } ?> <?php echo errorClass($errors, "logo"); ?>" for="logo-input">
                        <i class="fa-regular fa-image"></i>

                        <span class="edit-upload-title" id="logo-title">Upload Organization Logo</span>

                        <span class="edit-upload-text">Choose an image from your device</span>
                        <span class="edit-upload-text">JPG, PNG · Recommended: landscape image</span>

                        <?php if ($currentLogo != "") { ?>
                            <img class="upload-preview" src="<?php echo BASE_URL; ?>/frontend/assets/uploads/logos/<?php echo safe($currentLogo); ?>" alt="Current logo">
                        <?php } ?>
                    </label>

                    <input type="file" name="logo" id="logo-input" accept=".jpg,.jpeg,.png" class="edit-file">
                    <p class="field-error"><?php echo errorText($errors, "logo"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="organization-name">Organization Name *</label>
                    <input type="text"
                           name="organization_name"
                           id="organization-name"
                           class="edit-input <?php echo errorClass($errors, "organization_name"); ?>"
                           value="<?php echo formValue($form, "organization_name"); ?>"
                           placeholder="Enter the organization name">
                    <p class="field-error"><?php echo errorText($errors, "organization_name"); ?></p>
                </div>

                <div class="edit-field">
                    <span class="edit-field-label">Organization Type *</span>

                    <div class="edit-options <?php echo errorClass($errors, "organization_type"); ?>">
                        <?php foreach ($organizationTypes as $type) { ?>
                            <label class="edit-option">
                                <input type="radio"
                                       name="organization_type"
                                       value="<?php echo safe($type); ?>"
                                       <?php if ($selectedType == $type) { echo "checked"; } ?>>
                                <span><?php echo safe($type); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                    <p class="field-error"><?php echo errorText($errors, "organization_type"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="about">About Your Organization *</label>
                    <textarea name="about"
                              id="about"
                              class="edit-input edit-textarea <?php echo errorClass($errors, "about"); ?>"
                              placeholder="Describe your mission and how your organization helps the community."><?php echo formValue($form, "about"); ?></textarea>
                    <p class="field-error"><?php echo errorText($errors, "about"); ?></p>
                </div>

                <div class="edit-field">
                    <span class="edit-field-label">Cause Area *</span>

                    <div class="edit-options <?php echo errorClass($errors, "cause_areas"); ?>">
                        <?php foreach ($causeOptions as $value => $label) { ?>
                            <label class="edit-option">
                                <input type="checkbox"
                                       name="cause_areas[]"
                                       value="<?php echo $value; ?>"
                                       <?php if (in_array($value, $selectedCauses)) { echo "checked"; } ?>>
                                <span><?php echo $label; ?></span>
                            </label>
                        <?php } ?>
                    </div>
                    <p class="field-error"><?php echo errorText($errors, "cause_areas"); ?></p>
                </div>


                <hr class="edit-line edit-line-space">

                <h2 class="edit-section-title">Location and Contact</h2>

                <div class="edit-field">
                    <label class="edit-field-label" for="city-province">City / Province *</label>
                    <input type="text"
                           name="city_province"
                           id="city-province"
                           class="edit-input <?php echo errorClass($errors, "city_province"); ?>"
                           value="<?php echo formValue($form, "city_province"); ?>"
                           placeholder="Enter the city and province">
                    <p class="field-error"><?php echo errorText($errors, "city_province"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="street-address">Street Address</label>
                    <input type="text"
                           name="street_address"
                           id="street-address"
                           class="edit-input <?php echo errorClass($errors, "street_address"); ?>"
                           value="<?php echo formValue($form, "street_address"); ?>"
                           placeholder="Street, building, or office address (optional)">
                    <p class="field-error"><?php echo errorText($errors, "street_address"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="email">Organization Email *</label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="edit-input <?php echo errorClass($errors, "email"); ?>"
                           value="<?php echo formValue($form, "email"); ?>"
                           placeholder="Enter the organization email address">
                    <p class="field-error"><?php echo errorText($errors, "email"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="contact-number">Contact Number</label>
                    <input type="text"
                           name="contact_number"
                           id="contact-number"
                           class="edit-input phone-input <?php echo errorClass($errors, "contact_number"); ?>"
                           value="<?php echo formValue($form, "contact_number"); ?>"
                           placeholder="09XX XXX XXXX">
                    <p class="field-error"><?php echo errorText($errors, "contact_number"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="website">Website or Social Media Page</label>
                    <input type="text"
                           name="website"
                           id="website"
                           class="edit-input <?php echo errorClass($errors, "website"); ?>"
                           value="<?php echo formValue($form, "website"); ?>"
                           placeholder="https://... (optional)">
                    <p class="field-error"><?php echo errorText($errors, "website"); ?></p>
                </div>


                <hr class="edit-line edit-line-space">

                <h2 class="edit-section-title">Organization Representative</h2>
                <p class="edit-note">Who will manage your organization's HelpHive account?</p>

                <div class="edit-field">
                    <label class="edit-field-label" for="contact-name">Contact Person's Full Name *</label>
                    <input type="text"
                           name="contact_name"
                           id="contact-name"
                           class="edit-input <?php echo errorClass($errors, "contact_name"); ?>"
                           value="<?php echo formValue($form, "contact_name"); ?>"
                           placeholder="Enter full name">
                    <p class="field-error"><?php echo errorText($errors, "contact_name"); ?></p>
                </div>

                <div class="edit-field">
                    <label class="edit-field-label" for="position">Position / Role *</label>
                    <input type="text"
                           name="position"
                           id="position"
                           class="edit-input <?php echo errorClass($errors, "position"); ?>"
                           value="<?php echo formValue($form, "position"); ?>"
                           placeholder="e.g. Volunteer Coordinator">
                    <p class="field-error"><?php echo errorText($errors, "position"); ?></p>
                </div>

                <div class="edit-buttons">
                    <a href="<?php echo $managePage; ?>" class="edit-button edit-cancel">Cancel</a>
                    <button type="submit" class="edit-button edit-save">Save Changes</button>
                </div>

            </form>

        </div>

    </div>

</main>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/phone-input.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/image-preview.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/edit-organization.js"></script>

<?php include __DIR__ . "/../../components/footer-simple.php"; ?>
