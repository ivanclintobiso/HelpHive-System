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

$pageTitle = "Registration Submitted";
$pageCss = "registration-submitted";

include __DIR__ . "/../../../backend/settings/connection-with-test-mode.php";
include __DIR__ . "/../../../backend/database-queries/registration-queries.php";


function safe($text) {
    return htmlspecialchars($text);
}


$application = findMyApplication($connection, $_SESSION["user_id"], $opportunityId);

if ($application == null) {
    header("Location: ../opportunity.php?id=" . $opportunityId);
    exit;
}

$opportunity = getOpportunityDetails($connection, $opportunityId);

$activityName = "this opportunity";

if ($opportunity != null) {
    $activityName = $opportunity["title"];
}

$statusText = "Pending Review";
$statusIcon = "fa-solid fa-hourglass-half";

if ($application["status"] == "approved") {
    $statusText = "Approved";
    $statusIcon = "fa-regular fa-circle-check";
}

$backLink = BASE_URL . "/frontend/pages/opportunity.php?id=" . $opportunityId;

include __DIR__ . "/../../components/header.php";
?>

<main class="submitted-section">

    <div class="submitted-wrap">

        <div class="submitted-top">
            <a href="<?php echo $backLink; ?>" class="back-link">
                <i class="fa-solid fa-chevron-left"></i>
                Back
            </a>

            <p class="submitted-label">Registration Submitted</p>
        </div>

        <div class="submitted-card">

            <div class="submitted-body">

                <div class="check-circle">
                    <i class="fa-regular fa-circle-check"></i>
                </div>

                <h1 class="submitted-title">Registration Submitted!</h1>
                <p class="submitted-text">
                    Your registration for <?php echo safe($activityName); ?> has been submitted successfully.
                </p>

                <hr class="divider">

                <div class="status-row">
                    <p class="status-label">Application Status</p>

                    <span class="status-chip">
                        <i class="<?php echo $statusIcon; ?>"></i>
                        <?php echo $statusText; ?>
                    </span>
                </div>

                <div class="next-box">
                    <i class="fa-regular fa-clipboard next-icon"></i>

                    <div>
                        <p class="next-title">What's Next?</p>
                        <p class="next-text">
                            Please wait while the organization reviews your registration.
                            You'll be able to check your application status in your account.
                        </p>
                    </div>
                </div>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/my-applications.php" class="green-button">
                    View My Applications
                </a>

            </div>

            <div class="card-footer">
                <p>Submission is not approval. Your registration will be reviewed by the organizer.</p>
            </div>

        </div>

    </div>

</main>

<?php include __DIR__ . "/../../components/footer-simple.php"; ?>
