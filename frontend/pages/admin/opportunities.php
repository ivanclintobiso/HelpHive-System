<?php
// Opportunities publish automatically and are no longer reviewed by admins.
header("Location: dashboard.php");
exit;
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageTitle = "Opportunities";
$pageSubtitle = "All opportunities on HelpHive. Remove one that should not be there.";
$pageCss = "admin";

include __DIR__ . "/../../../backend/access-control/admin-required.php";

$searchText = getTextFromUrl("search");
$filterValue = getTextFromUrl("filter");
$pageNumber = (int) getTextFromUrl("page");

if ($filterValue == "") {
    $filterValue = "all";
}

if ($pageNumber < 1) {
    $pageNumber = 1;
}

$opportunities = getOpportunitiesForAdmin($connection);

$visibleOpportunities = [];

foreach ($opportunities as $opportunity) {
    if ($opportunity["status"] != "published" && $opportunity["status"] != "removed") {
        continue;
    }

    $searchableText = $opportunity["title"] . " " . $opportunity["organization_name"];

    if ($searchText != "" && stripos($searchableText, $searchText) === false) {
        continue;
    }

    if ($filterValue != "all" && $opportunity["status"] != $filterValue) {
        continue;
    }

    $visibleOpportunities[] = $opportunity;
}

$totalRows = count($visibleOpportunities);
$totalPages = getTotalPages($totalRows, 10);

if ($pageNumber > $totalPages) {
    $pageNumber = $totalPages;
}

$rows = getPageRows($visibleOpportunities, $pageNumber, 10);

$returnUrl = makeListLink($searchText, $filterValue, $pageNumber);

$filterOptions = [
    "all" => "All",
    "published" => "Published",
    "removed" => "Removed"
];

$searchPlaceholder = "Search by title or organization";

include __DIR__ . "/../../components/admin-top.php";
?>

<section class="admin-panel">

    <?php include __DIR__ . "/../../components/admin-toolbar.php"; ?>

    <div id="results">

        <div class="table-wrap">
            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Opportunity</th>
                        <th>Organization</th>
                        <th>Activity Date</th>
                        <th>Status</th>
                        <th class="actions-head">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($rows) == 0) { ?>
                        <tr>
                            <td colspan="5" class="table-empty">No opportunities found.</td>
                        </tr>
                    <?php } ?>

                    <?php foreach ($rows as $opportunity) { ?>

                        <tr>

                            <td>
                                <p class="cell-title"><?php echo safe($opportunity["title"]); ?></p>
                                <p class="cell-note"><?php echo safe($opportunity["location"]); ?></p>
                                <?php if ($opportunity["is_featured"] == 1) { ?>
                                    <span class="featured-chip">On the home page</span>
                                <?php } ?>
                            </td>

                            <td><?php echo safe($opportunity["organization_name"]); ?></td>

                            <td><?php echo formatAdminDate($opportunity["activity_date"]); ?></td>

                            <td>
                                <span class="status-chip <?php echo getStatusColor($opportunity["status"]); ?>">
                                    <?php echo getStatusLabel($opportunity["status"]); ?>
                                </span>
                            </td>

                            <td>
                                <div class="actions-cell">
                                    <button type="button"
                                            class="action-button neutral"
                                            data-target="opp-popup-<?php echo $opportunity["id"]; ?>">View</button>

                                    <?php if ($opportunity["is_featured"] == 1) { ?>
                                        <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/admin-featured-action.php" class="action-form">
                                            <?php echo csrfField(); ?>
                                            <input type="hidden" name="remove_id" value="<?php echo $opportunity["id"]; ?>">
                                            <input type="hidden" name="return_url" value="<?php echo safe($returnUrl); ?>">
                                            <button type="button"
                                                    class="action-button danger confirm-button"
                                                    data-title="Remove from home page?"
                                                    data-message="<?php echo safe("Remove " . $opportunity["title"] . " from the home page? The opportunity will stay published."); ?>"
                                                    data-yes="Remove"
                                                    data-style="danger"
                                                    data-reason="no">Unfeature</button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>
        </div>

        <?php foreach ($rows as $opportunity) { ?>
            <?php include __DIR__ . "/../../components/admin-opportunity-popup.php"; ?>
        <?php } ?>

        <?php include __DIR__ . "/../../components/admin-pagination.php"; ?>

    </div>

</section>

<?php include __DIR__ . "/../../components/admin-bottom.php"; ?>