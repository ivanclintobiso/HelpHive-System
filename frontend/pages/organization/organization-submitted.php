<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
session_start();

include_once __DIR__ . "/../../../backend/settings/app-settings.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: organization-intro.php?auth=login");
    exit;
}

include __DIR__ . "/../../../backend/settings/connection-with-test-mode.php";
include __DIR__ . "/../../../backend/database-queries/organization-queries.php";

$organization = getMyOrganization($connection, $_SESSION["user_id"]);

if ($organization == null) {
    header("Location: register-organization.php");
    exit;
}

$pageTitle = "Registration Submitted";
$pageCss = "organization-submitted";

include __DIR__ . "/../../components/header.php";
?>

<main class="submitted-section">

    <div class="submitted-container">

        <div class="submitted-top">
            <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/organization-intro.php" class="submitted-back">
                <i class="fa-solid fa-chevron-left"></i>
                Back to Register Organization
            </a>

            <span class="submitted-label">Registration Submitted</span>
        </div>

        <div class="submitted-card">

            <div class="submitted-body">

                <div class="submitted-check">
                    <i class="fa-regular fa-circle-check"></i>
                </div>

                <h1 class="submitted-title">Registration Submitted!</h1>

                <p class="submitted-text">
                    Thank you for bringing your organization to HelpHive. We're excited to help you connect with people who share your mission.
                </p>

                <hr class="submitted-line">

                <h2 class="submitted-next">What Happens Next?</h2>

                <div class="submitted-step">
                    <i class="fa-regular fa-file-lines"></i>
                    <div>
                        <p class="submitted-step-title">1. Profile Review</p>
                        <p class="submitted-step-text">Our team will review your organization details.</p>
                    </div>
                </div>

                <div class="submitted-step">
                    <i class="fa-regular fa-envelope"></i>
                    <div>
                        <p class="submitted-step-title">2. Await Confirmation</p>
                        <p class="submitted-step-text">You'll be notified when your organization profile has been reviewed.</p>
                    </div>
                </div>

                <div class="submitted-step">
                    <i class="fa-solid fa-users"></i>
                    <div>
                        <p class="submitted-step-title">3. Start Connecting</p>
                        <p class="submitted-step-text">Once approved, you can publish volunteer opportunities and manage registrations.</p>
                    </div>
                </div>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/home.php" class="submitted-button">Back to Home</a>

            </div>

            <div class="submitted-strip">
                Your registration has been submitted successfully. Our team will review your organization's information before approval.
            </div>

        </div>

    </div>

</main>

<?php include __DIR__ . "/../../components/footer-simple.php"; ?>
