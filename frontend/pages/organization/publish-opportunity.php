<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageTitle = "Post an Opportunity";
$pageCss = "organization-dashboard";
$extraCss = ["image-preview"];

$pageSubtitle = "Share a volunteering activity and connect with people who care about your cause.";
$emptyHeading = "No organization yet";
$emptyMessage = "You need to register an organization before you can post an opportunity.";

include __DIR__ . "/../../../backend/access-control/organization-required.php";

if ($organization["status"] != "approved") {
    include __DIR__ . "/../../components/organization-not-approved.php";
    exit;
}


$errors = [];

if (isset($_SESSION["opportunity_errors"])) {
    $errors = $_SESSION["opportunity_errors"];
    unset($_SESSION["opportunity_errors"]);
}

$old = [];

if (isset($_SESSION["opportunity_old"])) {
    $old = $_SESSION["opportunity_old"];
    unset($_SESSION["opportunity_old"]);
}

$popup = "";

if (isset($_SESSION["opportunity_popup"])) {
    $popup = $_SESSION["opportunity_popup"];
    unset($_SESSION["opportunity_popup"]);
}

$draftId = 0;
$currentImage = "";
$editId = (int) getTextFromUrl("id");

if ($editId > 0) {
    $draft = getOrganizationOpportunity($connection, $organization["id"], $editId);

    if ($draft != null && ($draft["status"] == "draft" || $draft["status"] == "rejected")) {
        $draftId = $draft["id"];
        $currentImage = $draft["image"];

        if (count($old) == 0) {
            $draftStartTime = "";
            if ($draft["start_time"] != "") {
                $draftStartTime = substr($draft["start_time"], 0, 5);
            }

            $draftEndTime = "";
            if ($draft["end_time"] != "") {
                $draftEndTime = substr($draft["end_time"], 0, 5);
            }

            $draftVolunteers = "";
            if ($draft["volunteers_needed"] > 0) {
                $draftVolunteers = $draft["volunteers_needed"];
            }

            $old = [
                "title" => $draft["title"],
                "cause" => explode(",", $draft["cause"]),
                "short_description" => $draft["short_description"],
                "about" => $draft["about"],
                "what_youll_do" => $draft["what_youll_do"],
                "activity_date" => $draft["activity_date"],
                "location_type" => $draft["location_type"],
                "start_time" => $draftStartTime,
                "end_time" => $draftEndTime,
                "location" => $draft["location"],
                "volunteers_needed" => $draftVolunteers,
                "good_for" => explode(",", $draft["good_for"]),
                "duration" => $draft["duration"],
                "skills" => explode(",", $draft["skills"]),
                "requirements" => $draft["requirements"],
                "instructions" => $draft["instructions"]
            ];
        }
    }
}

function getOldText($old, $name) {
    if (!isset($old[$name])) {
        return "";
    }

    if (is_array($old[$name])) {
        return "";
    }

    return htmlspecialchars($old[$name]);
}

function getOldChecked($old, $name, $value) {
    if (!isset($old[$name])) {
        return "";
    }

    if (is_array($old[$name])) {
        if (in_array($value, $old[$name])) {
            return "checked";
        }

        return "";
    }

    if ($old[$name] == $value) {
        return "checked";
    }

    return "";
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


$locationTypeOptions = [
    "On-site" => "On-site",
    "Remote" => "Remote"
];

$goodForOptions = [
    "students" => "Students",
    "beginners" => "Beginners",
    "groups" => "Groups",
    "individuals" => "Individuals"
];

$durationOptions = [
    "one-day" => "One day",
    "few-days" => "A few days",
    "ongoing" => "Ongoing"
];

include __DIR__ . "/../../components/header.php";
?>

<div class="account-layout">

    <?php include __DIR__ . "/../../components/sidebar.php"; ?>

    <main class="account-main">

        <h1 class="page-title">Post an Opportunity</h1>
        <p class="page-subtitle">Share a volunteering activity and connect with people who care about your cause.</p>

        <?php if (isset($errors["general"])) { ?>
            <div class="error-box">
                <p><?php echo safe($errors["general"]); ?></p>
            </div>
        <?php } ?>

        <form action="<?php echo BASE_URL; ?>/backend/form-actions/publish-opportunity-action.php"
              method="post"
              enctype="multipart/form-data"
              novalidate>
            <?php echo csrfField(); ?>

            <input type="hidden" name="opportunity_id" value="<?php echo $draftId; ?>">

            <section class="panel form-panel">

                <h2 class="panel-title">Opportunity Details</h2>
                <p class="form-note">Posting as <?php echo safe($organization["organization_name"]); ?></p>

                <div class="form-field">
                    <span class="field-label">Opportunity Image *</span>

                    <label class="upload-box <?php if ($currentImage != "") { echo "has-preview"; } ?> <?php echo errorClass($errors, "image"); ?>" for="image-input">
                        <i class="fa-regular fa-image"></i>
                        <p class="upload-title" id="upload-title">Upload an Opportunity Image</p>
                        <p class="upload-text">Choose an image from your device</p>
                        <p class="upload-hint">JPG, PNG · Recommended: landscape image</p>

                        <?php if ($currentImage != "") { ?>
                            <img class="upload-preview" src="<?php echo BASE_URL; ?>/frontend/assets/uploads/opportunities/<?php echo safe($currentImage); ?>" alt="Current image">
                        <?php } ?>
                    </label>

                    <input type="file" name="image" id="image-input" accept=".jpg,.jpeg,.png" class="hidden-input">
                    <p class="field-error"><?php echo errorText($errors, "image"); ?></p>
                </div>

                <div class="form-field">
                    <label class="field-label" for="title">Opportunity Title *</label>
                    <input type="text"
                           name="title"
                           id="title"
                           class="text-input <?php echo errorClass($errors, "title"); ?>"
                           value="<?php echo getOldText($old, "title"); ?>"
                           placeholder="Enter the opportunity title">
                    <p class="field-error"><?php echo errorText($errors, "title"); ?></p>
                </div>

                <div class="form-field">
                    <span class="field-label">Cause Area *</span>

                    <div class="option-list <?php echo errorClass($errors, "cause"); ?>">
                        <?php foreach ($causeOptions as $value => $label) { ?>
                            <label class="option-row">
                                <input type="checkbox"
                                       name="cause[]"
                                       class="checkbox-input"
                                       value="<?php echo $value; ?>"
                                       <?php echo getOldChecked($old, "cause", $value); ?>>
                                <?php echo $label; ?>
                            </label>
                        <?php } ?>
                    </div>
                    <p class="field-error"><?php echo errorText($errors, "cause"); ?></p>
                </div>

                <div class="form-field">
                    <label class="field-label" for="short-description">Short Description *</label>
                    <input type="text"
                           name="short_description"
                           id="short-description"
                           class="text-input <?php echo errorClass($errors, "short_description"); ?>"
                           value="<?php echo getOldText($old, "short_description"); ?>"
                           placeholder="A brief summary displayed below the opportunity title on the public listing.">
                    <p class="field-error"><?php echo errorText($errors, "short_description"); ?></p>
                </div>

                <div class="form-field">
                    <label class="field-label" for="about">About This Opportunity *</label>
                    <textarea name="about"
                              id="about"
                              class="text-input text-area <?php echo errorClass($errors, "about"); ?>"
                              placeholder="Explain the purpose of the activity and why it matters."><?php echo getOldText($old, "about"); ?></textarea>
                    <p class="field-error"><?php echo errorText($errors, "about"); ?></p>
                </div>

                <div class="form-field">
                    <label class="field-label" for="what-youll-do">What You'll Do *</label>
                    <textarea name="what_youll_do"
                              id="what-youll-do"
                              class="text-input text-area <?php echo errorClass($errors, "what_youll_do"); ?>"
                              placeholder="List the main tasks volunteers will perform."><?php echo getOldText($old, "what_youll_do"); ?></textarea>
                    <p class="field-error"><?php echo errorText($errors, "what_youll_do"); ?></p>
                </div>


                <hr class="form-line">


                <h2 class="panel-title">Date &amp; Location</h2>

                <div class="form-grid">

                    <div class="form-field">
                        <label class="field-label" for="activity-date">Activity Date *</label>
                        <input type="date"
                               name="activity_date"
                               id="activity-date"
                               class="text-input <?php echo errorClass($errors, "activity_date"); ?>"
                               value="<?php echo getOldText($old, "activity_date"); ?>">
                    <p class="field-error"><?php echo errorText($errors, "activity_date"); ?></p>
                    </div>

                    <div class="form-field">
                        <span class="field-label">Location Type *</span>

                        <div class="option-list option-list-tight <?php echo errorClass($errors, "location_type"); ?>">
                            <?php foreach ($locationTypeOptions as $value => $label) { ?>
                                <label class="option-row">
                                    <input type="radio"
                                           name="location_type"
                                           class="radio-input"
                                           value="<?php echo $value; ?>"
                                           <?php echo getOldChecked($old, "location_type", $value); ?>>
                                    <?php echo $label; ?>
                                </label>
                            <?php } ?>
                        </div>
                        <p class="field-error"><?php echo errorText($errors, "location_type"); ?></p>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="start-time">Start Time *</label>
                        <input type="time"
                               name="start_time"
                               id="start-time"
                               class="text-input <?php echo errorClass($errors, "start_time"); ?>"
                               value="<?php echo getOldText($old, "start_time"); ?>">
                    <p class="field-error"><?php echo errorText($errors, "start_time"); ?></p>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="end-time">End Time *</label>
                        <input type="time"
                               name="end_time"
                               id="end-time"
                               class="text-input <?php echo errorClass($errors, "end_time"); ?>"
                               value="<?php echo getOldText($old, "end_time"); ?>">
                    <p class="field-error"><?php echo errorText($errors, "end_time"); ?></p>
                    </div>

                </div>

                <div class="form-field">
                    <label class="field-label" for="location">Activity Location *</label>
                    <input type="text"
                           name="location"
                           id="location"
                           class="text-input <?php echo errorClass($errors, "location"); ?>"
                           value="<?php echo getOldText($old, "location"); ?>"
                           placeholder="Enter venue and city">
                    <p class="field-error"><?php echo errorText($errors, "location"); ?></p>
                </div>

                <p class="form-note form-note-small">
                    For remote activities, provide the online meeting details or explain how volunteers will receive them
                </p>


                <hr class="form-line">


                <h2 class="panel-title">Volunteer Requirements</h2>

                <div class="form-field">
                    <label class="field-label" for="volunteers-needed">Number of Volunteers Needed *</label>
                    <input type="number"
                           name="volunteers_needed"
                           id="volunteers-needed"
                           class="text-input <?php echo errorClass($errors, "volunteers_needed"); ?>"
                           min="1"
                           step="1"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           value="<?php echo getOldText($old, "volunteers_needed"); ?>"
                           placeholder="Enter the number of volunteers needed">
                    <p class="field-error"><?php echo errorText($errors, "volunteers_needed"); ?></p>
                </div>

                <div class="form-field">
                    <span class="field-label">Good For *</span>

                    <div class="option-list <?php echo errorClass($errors, "good_for"); ?>">
                        <?php foreach ($goodForOptions as $value => $label) { ?>
                            <label class="option-row">
                                <input type="checkbox"
                                       name="good_for[]"
                                       class="checkbox-input"
                                       value="<?php echo $value; ?>"
                                       <?php echo getOldChecked($old, "good_for", $value); ?>>
                                <?php echo $label; ?>
                            </label>
                        <?php } ?>
                    </div>
                    <p class="field-error"><?php echo errorText($errors, "good_for"); ?></p>
                </div>

                <div class="form-field">
                    <span class="field-label">Duration *</span>

                    <div class="option-list <?php echo errorClass($errors, "duration"); ?>">
                        <?php foreach ($durationOptions as $value => $label) { ?>
                            <label class="option-row">
                                <input type="radio"
                                       name="duration"
                                       class="radio-input"
                                       value="<?php echo $value; ?>"
                                       <?php echo getOldChecked($old, "duration", $value); ?>>
                                <?php echo $label; ?>
                            </label>
                        <?php } ?>
                    </div>
                    <p class="field-error"><?php echo errorText($errors, "duration"); ?></p>
                </div>

                <div class="form-field">
                    <span class="field-label">Skills Needed</span>

                    <div class="option-list <?php echo errorClass($errors, "skills"); ?>">
                        <?php foreach ($skillOptions as $value => $label) { ?>
                            <label class="option-row">
                                <input type="checkbox"
                                       name="skills[]"
                                       class="checkbox-input"
                                       value="<?php echo $value; ?>"
                                       <?php echo getOldChecked($old, "skills", $value); ?>>
                                <?php echo $label; ?>
                            </label>
                        <?php } ?>
                    </div>
                    <p class="field-error"><?php echo errorText($errors, "skills"); ?></p>
                </div>

                <div class="form-field">
                    <label class="field-label" for="requirements">Requirements *</label>
                    <input type="text"
                           name="requirements"
                           id="requirements"
                           class="text-input <?php echo errorClass($errors, "requirements"); ?>"
                           value="<?php echo getOldText($old, "requirements"); ?>"
                           maxlength="255"
                           placeholder="Example: Must be 18 years old and above">
                    <p class="field-error"><?php echo errorText($errors, "requirements"); ?></p>
                </div>

                <div class="form-field form-field-last">
                    <label class="field-label" for="instructions">Additional Instructions *</label>
                    <input type="text"
                           name="instructions"
                           id="instructions"
                           class="text-input <?php echo errorClass($errors, "instructions"); ?>"
                           value="<?php echo getOldText($old, "instructions"); ?>"
                           placeholder="What should volunteers bring or prepare?">
                    <p class="field-error"><?php echo errorText($errors, "instructions"); ?></p>
                </div>

            </section>

            <div class="button-row">
                <button type="submit" name="action" value="draft" class="pill-button pill-outline">Save as Draft</button>
                <button type="submit" name="action" value="publish" class="pill-button pill-yellow">Publish Opportunity</button>
            </div>

            <p class="form-note form-note-small">* Required fields. Drafts are not visible to volunteers until published.</p>

        </form>

    </main>

</div>

<?php if ($popup == "draft") { ?>
    <div class="popup-overlay" id="popup-overlay">

        <div class="draft-popup">

            <div class="draft-popup-body">

                <span class="popup-icon"><i class="fa-regular fa-circle-check"></i></span>

                <h2 class="popup-title">Draft Saved Successfully!</h2>

                <p class="popup-text">
                    Your volunteer opportunity has been saved as a draft. You can continue editing it or publish it when you're ready.
                </p>

                <hr class="popup-line">

                <div class="popup-buttons">
                    <button type="button" class="popup-button popup-green" id="continue-editing">Continue Editing</button>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/my-organization.php" class="popup-button popup-outline">
                        Back to My Organization
                    </a>
                </div>

            </div>

            <p class="draft-popup-footer">Your draft will remain private until you publish it.</p>

        </div>

    </div>
    
<?php } ?>

<?php if ($popup == "published") { ?>
    <div class="popup-overlay">

        <div class="toast-popup"
             id="published-toast"
             data-redirect="<?php echo BASE_URL; ?>/frontend/pages/organization/my-organization.php">

            <span class="popup-icon"><i class="fa-regular fa-circle-check"></i></span>

            <h2 class="popup-title">Opportunity published successfully!</h2>

            <p class="popup-text">
                Your volunteer opportunity is now live and available for volunteers to discover.
            </p>

        </div>

    </div>
<?php } ?>

<?php if ($popup == "submitted") { ?>
    <div class="popup-overlay">

        <div class="toast-popup"
             id="published-toast"
             data-redirect="<?php echo BASE_URL; ?>/frontend/pages/organization/my-organization.php">

            <span class="popup-icon"><i class="fa-regular fa-circle-check"></i></span>

            <h2 class="popup-title">Opportunity submitted for review!</h2>

            <p class="popup-text">
                An admin will review it first. You will get a notification once it is approved.
            </p>

        </div>

    </div>
<?php } ?>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/image-preview.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/publish-opportunity.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/integer-input.js"></script>

<?php include __DIR__ . "/../../components/footer.php"; ?>