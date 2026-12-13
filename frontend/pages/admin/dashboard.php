<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageTitle = "Dashboard";
$pageSubtitle = "Overview of HelpHive and the requests waiting for you.";
$pageCss = "admin";

include __DIR__ . "/../../../backend/access-control/admin-required.php";

$adminCounts = getAdminCounts($connection);

$users = getAllUsers($connection);
$organizations = getOrganizationsForAdmin($connection);
$opportunities = getOpportunitiesForAdmin($connection);

$activeOpportunityCount = 0;

foreach ($opportunities as $opportunity) {
    if ($opportunity["status"] == "published") {
        $activeOpportunityCount = $activeOpportunityCount + 1;
    }
}

$pendingOrganizations = [];

foreach ($organizations as $organization) {
    if ($organization["status"] == "pending") {
        $pendingOrganizations[] = $organization;
    }
}

$pendingOpportunities = [];

foreach ($opportunities as $opportunity) {
    if ($opportunity["status"] == "pending_review") {
        $pendingOpportunities[] = $opportunity;
    }
}

$publishedOpportunities = [];
$featuredCount = 0;

foreach ($opportunities as $opportunity) {
    if ($opportunity["status"] == "published") {
        $publishedOpportunities[] = $opportunity;

        if ($opportunity["is_featured"] == 1) {
            $featuredCount = $featuredCount + 1;
        }
    }
}

$latestOrganizations = array_slice($pendingOrganizations, 0, 5);
// Opportunities publish automatically, so there is nothing to review here.
$latestOpportunities = [];

include __DIR__ . "/../../components/admin-top.php";
?>

<div class="stat-grid">

    <div class="stat-card">
        <span class="stat-icon"><i class="fa-solid fa-user-group"></i></span>
        <p class="stat-number"><?php echo count(array_filter($users, function ($user) { return $user["role"] != "admin"; })); ?></p>
        <p class="stat-label">Total Users</p>
    </div>

    <div class="stat-card">
        <span class="stat-icon"><i class="fa-regular fa-calendar-days"></i></span>
        <p class="stat-number"><?php echo $activeOpportunityCount; ?></p>
        <p class="stat-label">Active Opportunities</p>
    </div>

    <div class="stat-card">
        <span class="stat-icon"><i class="fa-regular fa-building"></i></span>
        <p class="stat-number"><?php echo $adminCounts["pending_organizations"]; ?></p>
        <p class="stat-label">Pending Organizations</p>
    </div>

    <div class="stat-card">
        <span class="stat-icon"><i class="fa-regular fa-envelope"></i></span>
        <p class="stat-number"><?php echo $adminCounts["unread_messages"]; ?></p>
        <p class="stat-label">Unread Messages</p>
    </div>

</div>


<section class="admin-panel">

    <h2 class="panel-heading">Needs your attention</h2>

    <?php if (count($latestOrganizations) == 0 && count($latestOpportunities) == 0) { ?>
        <div class="empty-state">
            <h3>You're all caught up</h3>
            <p>There are no organizations or opportunities waiting for review.</p>
        </div>
    <?php } ?>

    <?php foreach ($latestOrganizations as $organization) { ?>

        <div class="attention-row">

            <div>
                <p class="attention-title"><?php echo safe($organization["organization_name"]); ?></p>
                <p class="attention-note">
                    New organization &middot; <?php echo safe($organization["city_province"]); ?>
                    &middot; <?php echo formatAdminDate($organization["created_at"]); ?>
                </p>
            </div>

            <div class="actions-cell">
                <a href="organization-requests.php" class="action-button neutral">Review</a>
            </div>

        </div>

    <?php } ?>

    <?php foreach ($latestOpportunities as $opportunity) { ?>

        <div class="attention-row">

            <div>
                <p class="attention-title"><?php echo safe($opportunity["title"]); ?></p>
                <p class="attention-note">
                    New opportunity from <?php echo safe($opportunity["organization_name"]); ?>
                    &middot; <?php echo formatAdminDate($opportunity["created_at"]); ?>
                </p>
            </div>

            <div class="actions-cell">
                <a href="opportunity-requests.php" class="action-button neutral">Review</a>
            </div>

        </div>

    <?php } ?>

</section>

<section class="admin-panel">

    <h2 class="panel-heading">Home page: Causes you can support</h2>

    <p class="featured-note">
        Choose up to 4 available opportunities to show on the home page.
        If you choose none, the home page shows the default causes.
    </p>

    <?php if (count($publishedOpportunities) == 0) { ?>
        <div class="empty-state">
            <h3>No available opportunities yet</h3>
            <p>Published opportunities will appear here so you can choose them.</p>
        </div>
    <?php } else { ?>

        <form action="<?php echo BASE_URL; ?>/backend/form-actions/admin-featured-action.php" method="POST">
            <?php echo csrfField(); ?>

            <input type="hidden" name="return_url" value="dashboard.php">

            <?php foreach ($publishedOpportunities as $opportunity) { ?>

                <label class="featured-row">

                    <input type="checkbox"
                           name="featured_ids[]"
                           class="featured-checkbox"
                           value="<?php echo $opportunity["id"]; ?>"
                           <?php if ($opportunity["is_featured"] == 1) { echo "checked"; } ?>>

                    <span>
                        <span class="attention-title"><?php echo safe($opportunity["title"]); ?></span>
                        <span class="attention-note"><?php echo safe($opportunity["organization_name"]); ?></span>
                    </span>

                </label>

            <?php } ?>

            <p class="featured-count">
                Selected: <span id="featured-count"><?php echo $featuredCount; ?></span> of 4
            </p>

            <button type="submit" class="action-button approve">Save home page</button>

        </form>

    <?php } ?>

</section>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/admin-featured.js"></script>

<?php include __DIR__ . "/../../components/admin-bottom.php"; ?>