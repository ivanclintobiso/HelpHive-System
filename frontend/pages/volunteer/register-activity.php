<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$opportunityId = 0;

if (isset($_GET["id"]) && !is_array($_GET["id"])) {
    $opportunityId = (int) $_GET["id"];
}

if (!isset($_SESSION["user_id"])) {
    header("Location: ../opportunity.php?id=" . $opportunityId . "&auth=login");
    exit;
}

$pageTitle = "Volunteer Registration";
$pageCss = "register-activity";

include __DIR__ . "/../../../backend/settings/connection-with-test-mode.php";
include __DIR__ . "/../../../backend/database-queries/registration-queries.php";
include __DIR__ . "/../../../backend/database-queries/user-queries.php";


function safe($text) {
    return htmlspecialchars($text);
}

function oldValue($old, $name) {
    if (isset($old[$name])) {
        return safe($old[$name]);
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


$errors = [];
$old = [];

if (isset($_SESSION["activity_errors"])) {
    $errors = $_SESSION["activity_errors"];
    unset($_SESSION["activity_errors"]);
}

if (isset($_SESSION["activity_old"])) {
    $old = $_SESSION["activity_old"];
    unset($_SESSION["activity_old"]);
}


$opportunity = getOpportunityDetails($connection, $opportunityId);
$existingApplication = null;
$profile = null;

if ($opportunity != null) {
    $existingApplication = findMyApplication($connection, $_SESSION["user_id"], $opportunityId);
    $profile = getUserProfile($connection, $_SESSION["user_id"]);
}

$fullName = "";
$email = "";
$contactNumber = "";

if ($profile != null) {
    $fullName = $profile["first_name"] . " " . $profile["last_name"];
    $email = $profile["email"];
    $contactNumber = $profile["phone"];
}

if (isset($old["contact_number"])) {
    $contactNumber = $old["contact_number"];
}

$confirmChecked = "";
if (isset($old["confirm_attend"])) {
    $confirmChecked = "checked";
}

$agreeChecked = "";
if (isset($old["agree_rules"])) {
    $agreeChecked = "checked";
}

$backLink = BASE_URL . "/frontend/pages/opportunity.php?id=" . $opportunityId;

include __DIR__ . "/../../components/header.php";
?>

<main class="register-section">

    <div class="register-wrap">

        <div class="register-top">
            <a href="<?php echo $backLink; ?>" class="back-link">
                <i class="fa-solid fa-chevron-left"></i>
                Back
            </a>

            <p class="register-label">Volunteer Registration</p>
        </div>


        <?php if ($opportunity == null) { ?>

            <div class="register-card message-card">
                <h2 class="message-title">This opportunity is not available</h2>
                <p class="message-text">It may have been removed or is not open for volunteers right now.</p>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/search.php" class="green-button">Browse Opportunities</a>
            </div>

        <?php } else if ($existingApplication != null) { ?>

            <div class="register-card message-card">
                <h2 class="message-title">You already registered</h2>
                <p class="message-text">
                    You already have a registration for <?php echo safe($opportunity["title"]); ?>.
                    You can check its status in your applications.
                </p>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/my-applications.php" class="green-button">View My Applications</a>
            </div>

        <?php } else if ($opportunity["has_ended"]) { ?>

            <div class="register-card message-card">
                <h2 class="message-title">Registration is closed</h2>
                <p class="message-text">
                    <?php echo safe($opportunity["title"]); ?> has already ended, so it is no longer accepting volunteers.
                </p>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/search.php" class="green-button">Browse Opportunities</a>
            </div>

        <?php } else { ?>

            <h1 class="register-title">Fill out this form</h1>
            <p class="required-note">*All fields are required</p>

            <div class="register-card">

                <form method="post"
                      action="<?php echo BASE_URL; ?>/backend/form-actions/register-activity-action.php"
                      id="register-form"
                      novalidate>
                    <?php echo csrfField(); ?>

                    <input type="hidden" name="opportunity_id" value="<?php echo $opportunityId; ?>">

                    <div class="register-body">

                        <?php if (isset($errors["general"])) { ?>
                            <div class="form-errors"><?php echo safe($errors["general"]); ?></div>
                        <?php } ?>

                        <h2 class="form-section-title">Your Information</h2>
                        <p class="form-section-text">Use your account details to complete your registration.</p>

                        <div class="form-group">
                            <label for="full-name" class="form-label">Full name*</label>
                            <input type="text"
                                   id="full-name"
                                   name="full_name"
                                   class="form-input"
                                   placeholder="Enter your full name"
                                   value="<?php echo safe($fullName); ?>"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address*</label>
                            <input type="text"
                                   id="email"
                                   name="email"
                                   class="form-input"
                                   placeholder="Enter your email address"
                                   value="<?php echo safe($email); ?>"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label for="contact-number" class="form-label">Contact Number*</label>
                            <input type="text"
                                   id="contact-number"
                                   name="contact_number"
                                   class="form-input phone-input <?php echo errorClass($errors, "contact_number"); ?>"
                                   placeholder="09XX XXX XXXX"
                                   value="<?php echo safe($contactNumber); ?>">
                            <p class="field-error" id="contact_number-error"><?php echo errorText($errors, "contact_number"); ?></p>
                        </div>

                        <hr class="divider">

                        <h2 class="form-section-title">A Few More Details</h2>

                        <div class="form-group">
                            <label for="reason" class="form-label">Why would you like to volunteer?*</label>
                            <textarea id="reason"
                                      name="reason"
                                      class="form-input form-textarea <?php echo errorClass($errors, "reason"); ?>"
                                      placeholder="Tell the organizer a little about your interest"><?php echo oldValue($old, "reason"); ?></textarea>
                            <p class="field-error" id="reason-error"><?php echo errorText($errors, "reason"); ?></p>
                        </div>

                        <div class="form-group">
                            <label for="notes" class="form-label">Is there anything you want to ask or tell us?*</label>
                            <textarea id="notes"
                                      name="notes"
                                      class="form-input form-textarea <?php echo errorClass($errors, "notes"); ?>"
                                      placeholder="Let us know what's on your mind"><?php echo oldValue($old, "notes"); ?></textarea>
                            <p class="field-error" id="notes-error"><?php echo errorText($errors, "notes"); ?></p>
                        </div>

                        <div class="check-list">

                            <label class="check-item">
                                <input type="radio" name="confirm_attend" value="yes" <?php echo $confirmChecked; ?>>
                                I confirm that I can attend the scheduled activity.
                            </label>
                            <p class="field-error" id="confirm_attend-error"><?php echo errorText($errors, "confirm_attend"); ?></p>

                            <label class="check-item">
                                <input type="radio" name="agree_rules" value="yes" <?php echo $agreeChecked; ?>>
                                I agree to follow the organizer's instructions or safety guidelines.
                            </label>
                            <p class="field-error" id="agree_rules-error"><?php echo errorText($errors, "agree_rules"); ?></p>

                        </div>

                        <button type="submit" class="green-button">Submit Registration</button>

                    </div>

                </form>

                <div class="card-footer">
                    <p>Review your details before submitting.</p>
                </div>

            </div>

        <?php } ?>

    </div>

</main>

<?php if ($opportunity != null && $existingApplication == null) { ?>
    <script src="<?php echo BASE_URL; ?>/frontend/assets/js/phone-input.js"></script>
    <script src="<?php echo BASE_URL; ?>/frontend/assets/js/register-activity.js"></script>
<?php } ?>

<?php include __DIR__ . "/../../components/footer-simple.php"; ?>
