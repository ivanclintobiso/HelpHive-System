<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Opportunity Details";
$pageCss = "opportunity";

include __DIR__ . "/../../backend/settings/guest-connection.php";
include __DIR__ . "/../../backend/database-queries/opportunity-queries.php";
include __DIR__ . "/../../backend/database-queries/user-queries.php";
include __DIR__ . "/../../backend/settings/search-form-data.php";

$opportunityId = (int) getTextFromUrl("id", "0");

$opportunity = getOpportunityDetails($connection, $opportunityId);

if ($opportunity != null) {
    $pageTitle = $opportunity["title"];
}

include __DIR__ . "/../components/header.php";

$savedIds = [];

if ($isLoggedIn) {
    include __DIR__ . "/../../backend/database-queries/saved-opportunity-queries.php";

    $savedIds = getSavedOpportunityIds($connection, $_SESSION["user_id"]);
}
?>

<main class="details-section">

    <div class="details-top">
        <a href="<?php echo BASE_URL; ?>/frontend/pages/search.php" class="back-link" id="back-link">
            <i class="fa-solid fa-chevron-left"></i>
            Back
        </a>

        <p class="details-label">Opportunity Details</p>
    </div>


    <?php if ($opportunity == null) { ?>

        <div class="no-results">
            <h3>This opportunity is not available</h3>
            <p>It may have been removed or is not open for volunteers right now.</p>
            <a href="<?php echo BASE_URL; ?>/frontend/pages/search.php" class="clear-link">Browse opportunities</a>
        </div>

    <?php } else { ?>

        <?php
        $bookmarkClass = "bookmark-button";

        if (in_array($opportunity["id"], $savedIds)) {
            $bookmarkClass = "bookmark-button saved";
        }

        $organizationLink = BASE_URL . "/frontend/pages/search.php?keyword=" . urlencode($opportunity["organization"]);
        ?>

        <article class="opportunity-card details-hero">

            <div class="card-image">
                <img src="<?php echo $opportunity["image_url"]; ?>"
                     alt="<?php echo safe($opportunity["title"]); ?>">
            </div>

            <div class="card-body">

                <button type="button"
                        class="<?php echo $bookmarkClass; ?>"
                        data-id="<?php echo $opportunity["id"]; ?>"
                        data-url="<?php echo BASE_URL; ?>/backend/form-actions/save-opportunity-action.php"
                        title="Save opportunity">
                    <img src="<?php echo BASE_URL; ?>/frontend/assets/images/saveoppurtunity-searchoppurtunitiespage.png" alt="" class="bookmark-icon">
                </button>

                <h1 class="card-title details-title"><?php echo safe($opportunity["title"]); ?></h1>

                <a href="<?php echo $organizationLink; ?>" class="details-organization">
                    <?php echo safe($opportunity["organization"]); ?>
                </a>

                <div class="details-causes">
                    <?php foreach ($opportunity["causes"] as $cause) { ?>
                        <?php if (isset($causeOptions[$cause])) { ?>
                            <span class="cause-tag cause-<?php echo $cause; ?>">
                                <?php echo $causeOptions[$cause]; ?>
                            </span>
                        <?php } ?>
                    <?php } ?>
                </div>

                <p class="card-description details-description"><?php echo safe($opportunity["description"]); ?></p>

                <div class="card-tags">

                    <?php if ($opportunity["location_type"] == "Remote") { ?>
                        <span class="tag tag-remote">Remote</span>
                    <?php } else { ?>
                        <span class="tag tag-onsite">On-site</span>
                    <?php } ?>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/location-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        <?php echo safe($opportunity["city"]); ?>
                    </span>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/date-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        <?php echo safe($opportunity["date_text"]); ?>
                    </span>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/goodfor-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        Good for <?php echo safe($opportunity["good_for"]); ?>
                    </span>

                    <span class="tag">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/duration-searchoppurtunitiespage.png" alt="" class="tag-icon">
                        <?php echo safe($opportunity["duration_text"]); ?>
                    </span>

                </div>

            </div>

        </article>


        <section class="details-card">

            <div class="details-main">

                <div class="info-row">

                    <div class="info-item">
                        <span class="info-icon">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/date-searchoppurtunitiespage.png" alt="">
                        </span>
                        <div>
                            <p class="info-label">Time</p>
                            <p class="info-value"><?php echo safe($opportunity["time_text"]); ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-icon">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/duration-searchoppurtunitiespage.png" alt="">
                        </span>
                        <div>
                            <p class="info-label">Duration</p>
                            <p class="info-value"><?php echo safe($opportunity["duration_text"]); ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-icon">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/skills-searchoppurtunitiespage.png" alt="">
                        </span>
                        <div>
                            <p class="info-label">Skills needed</p>
                            <p class="info-value"><?php echo safe($opportunity["skills_needed"]); ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-icon">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/temp-name-requirements-icon.png" alt="">
                        </span>
                        <div>
                            <p class="info-label">Requirements</p>
                            <p class="info-value"><?php echo safe($opportunity["requirements"]); ?></p>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-icon">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/goodfor-searchoppurtunitiespage.png" alt="">
                        </span>
                        <div>
                            <p class="info-label">Suitable for</p>
                            <p class="info-value"><?php echo safe($opportunity["suitable_for"]); ?></p>
                        </div>
                    </div>

                </div>

                <hr class="details-line">

                <h2 class="details-heading">About this opportunity</h2>
                <p class="details-text"><?php echo nl2br(safe($opportunity["about"])); ?></p>

                <h2 class="details-heading">What you'll do</h2>

                <ul class="steps-list">
                    <?php foreach ($opportunity["steps"] as $step) { ?>
                        <li><?php echo safe($step); ?></li>
                    <?php } ?>
                </ul>

                <?php if ($isLoggedIn) { ?>
                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/register-activity.php?id=<?php echo $opportunity["id"]; ?>"
                       class="register-button">
                        Register Now
                    </a>
                <?php } else { ?>
                    <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/login.php"
                       class="register-button open-login">
                        Register Now
                    </a>
                <?php } ?>

            </div>

            <div class="after-activity">

                <div class="after-box">
                    <img src="<?php echo BASE_URL; ?>/frontend/assets/images/myapplication-allprofilepage.png" alt="" class="after-icon">

                    <div>
                        <p class="after-title">After the activity</p>
                        <p class="after-text">
                            Your attendance and volunteer hours will be reviewed by the organization before they appear as verified hours in your HelpHive account.
                        </p>
                    </div>
                </div>

            </div>

        </section>

    <?php } ?>

</main>

<?php include __DIR__ . "/../components/unsave-modal.php"; ?>
<?php include __DIR__ . "/../components/saved-toast.php"; ?>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/unsave-modal.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/bookmark-toggle.js"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/opportunity.js"></script>

<?php include __DIR__ . "/../components/footer.php"; ?>
