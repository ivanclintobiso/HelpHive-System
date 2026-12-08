<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include __DIR__ . "/../access-control/admin-required.php";
stopIfCsrfInvalid();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . BASE_URL . "/frontend/pages/admin/dashboard.php");
    exit;
}

if (isset($_POST["remove_id"]) && !is_array($_POST["remove_id"])) {
    removeFeaturedOpportunity($connection, (int) $_POST["remove_id"]);

    finishAdminAction("The opportunity was removed from the home page.", false);
}

$chosenIds = [];

if (isset($_POST["featured_ids"]) && is_array($_POST["featured_ids"])) {
    foreach ($_POST["featured_ids"] as $chosenId) {
        $chosenIds[] = (int) $chosenId;
    }
}

if (count($chosenIds) > 4) {
    finishAdminAction("You can only choose up to 4 opportunities for the home page.", true);
}

$opportunities = getOpportunitiesForAdmin($connection);
$validIds = [];

foreach ($chosenIds as $chosenId) {
    $opportunity = findRowById($opportunities, $chosenId);

    if ($opportunity != null && $opportunity["status"] == "published") {
        $validIds[] = $chosenId;
    }
}

saveFeaturedOpportunities($connection, $validIds);

if (count($validIds) == 0) {
    finishAdminAction("The home page will show the default causes.", false);
}

finishAdminAction("The home page now shows " . count($validIds) . " chosen opportunities.", false);
