<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageTitle = "Manage Volunteers & Hours";
$pageCss = "organization-dashboard";

$pageSubtitle = "Review registrations, record attendance, and confirm completed service hours.";
$emptyHeading = "No volunteers to manage yet";
$emptyMessage = "Register your organization and post an opportunity to start receiving volunteers.";

include __DIR__ . "/../../../backend/access-control/organization-required.php";
include_once __DIR__ . "/../../../backend/database-queries/user-queries.php";


function showAttendanceForm($recordId, $result, $label, $buttonClass, $opportunityId, $status) {
    echo '<form action="' . BASE_URL . '/backend/form-actions/attendance-action.php" method="post">';
    echo csrfField();
    echo '<input type="hidden" name="record_id" value="' . $recordId . '">';
    echo '<input type="hidden" name="result" value="' . $result . '">';
    echo '<input type="hidden" name="opportunity" value="' . $opportunityId . '">';
    echo '<input type="hidden" name="status" value="' . $status . '">';
    echo '<button type="submit" class="pill-button ' . $buttonClass . ' pill-wide">' . $label . '</button>';
    echo '</form>';
}


function showVerifyButton($record, $opportunity, $label) {
    $expectedHours = 1;
    $activityDate = "";

    if ($opportunity != null) {
        $expectedHours = getExpectedHours($opportunity);
    }

    if (isset($record["activity_date"]) && $record["activity_date"] != "") {
        $activityDate = formatDateText($record["activity_date"]);
    }

    $attendance = "present";

    if (isset($record["attendance"]) && $record["attendance"] != "not_recorded") {
        $attendance = $record["attendance"];
    }

    $confirmedHours = $expectedHours;

    if ($record["hours_verified"] == 1 && $record["attendance"] == "present" && $record["hours"] > 0) {
        $confirmedHours = (float) $record["hours"];
    }

    $notes = "";

    if (isset($record["organizer_notes"])) {
        $notes = $record["organizer_notes"];
    }

    echo '<button type="button" class="pill-button pill-dark pill-wide open-verify-modal"'
        . ' data-record-id="' . (int) $record["id"] . '"'
        . ' data-name="' . safe($record["name"]) . '"'
        . ' data-date="' . safe($activityDate) . '"'
        . ' data-expected="' . safe((string) $expectedHours) . '"'
        . ' data-confirmed="' . safe((string) $confirmedHours) . '"'
        . ' data-attendance="' . safe($attendance) . '"'
        . ' data-notes="' . safe($notes) . '">'
        . $label
        . '</button>';
}


function showProfileButton($record, $profile) {
    $imageName = "profile1-defaultrandomprofile.png";

    if ($profile != null && !empty($profile["profile_image"])) {
        $imageName = $profile["profile_image"];
    }

    $fields = [
        "name" => $record["name"],
        "email" => ($profile != null && $profile["email"] != "") ? $profile["email"] : $record["email"],
        "phone" => $profile != null ? $profile["phone"] : "",
        "location" => $profile != null ? $profile["location"] : "",
        "about" => $profile != null ? $profile["about_me"] : "",
        "causes" => $profile != null ? $profile["causes"] : "",
        "skills" => $profile != null ? $profile["skills"] : "",
        "joined" => $profile != null ? date("F Y", strtotime($profile["created_at"])) : "",
        "image" => BASE_URL . "/frontend/assets/images/" . $imageName
    ];

    echo '<button type="button" class="pill-button pill-outline pill-small open-profile-modal"';

    foreach ($fields as $key => $value) {
        echo ' data-' . $key . '="' . safe((string) $value) . '"';
    }

    echo '>View profile</button>';
}


function makeVolunteersLink($opportunityId, $status) {
    $query = [];

    if ($opportunityId > 0) {
        $query["opportunity"] = $opportunityId;
    }

    if ($status != "all") {
        $query["status"] = $status;
    }

    if (count($query) == 0) {
        return "applicants.php";
    }

    return "applicants.php?" . http_build_query($query);
}


$statusOptions = [
    "all" => "All Volunteers",
    "registered" => "Registered",
    "pending" => "Pending",
    "verified" => "Verified",
    "absent" => "Absent",
    "excused" => "Excused"
];

$statusLabels = [
    "registered" => "Registered",
    "pending" => "Pending",
    "verified" => "Verified",
    "absent" => "Absent",
    "excused" => "Excused"
];

$attendanceLabels = [
    "present" => "Present",
    "absent" => "Absent",
    "excused" => "Excused",
    "not_recorded" => "Not recorded"
];


$flashMessage = null;

if (isset($_SESSION["volunteer_message"])) {
    $flashMessage = $_SESSION["volunteer_message"];
    unset($_SESSION["volunteer_message"]);
}

$opportunities = getOrganizationOpportunities($connection, $organization["id"]);
$allRecords = getOrganizationVolunteerRecords($connection, $organization["id"]);

$opportunitiesById = [];

foreach ($opportunities as $opportunity) {
    $opportunitiesById[$opportunity["id"]] = $opportunity;
}
$totals = getVolunteerTotals($allRecords);

$selectedOpportunityId = (int) getTextFromUrl("opportunity");
$selectedStatus = getTextFromUrl("status");

if (!isset($statusOptions[$selectedStatus])) {
    $selectedStatus = "all";
}

$opportunityRecords = [];

foreach ($allRecords as $record) {
    if ($selectedOpportunityId == 0 || $record["opportunity_id"] == $selectedOpportunityId) {
        $opportunityRecords[] = $record;
    }
}

$visibleRecords = [];

foreach ($opportunityRecords as $record) {
    if ($selectedStatus == "all" || getRecordStatus($record) == $selectedStatus) {
        $visibleRecords[] = $record;
    }
}

include __DIR__ . "/../../components/header.php";
?>

<div class="account-layout">

    <?php include __DIR__ . "/../../components/sidebar.php"; ?>

    <main class="account-main">

        <h1 class="page-title">Manage Volunteers &amp; Hours</h1>
        <p class="page-subtitle">Review registrations, record attendance, and confirm completed service hours.</p>

        <?php if ($flashMessage != null) { ?>
            <p class="flash-message flash-<?php echo safe($flashMessage["type"]); ?>">
                <?php echo safe($flashMessage["text"]); ?>
            </p>
        <?php } ?>

        <?php if (count($opportunities) == 0) { ?>

            <div class="empty-state">
                <h3>No opportunities posted yet</h3>
                <p>Post an opportunity first. Volunteers who register will show up here.</p>
                <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/publish-opportunity.php" class="empty-link">
                    Post an opportunity
                </a>
            </div>

        <?php } else if (count($allRecords) == 0) { ?>

            <div class="empty-state">
                <h3>No volunteers have registered yet</h3>
                <p>When volunteers register for your opportunities, you can manage their attendance and hours here.</p>
                <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/my-organization.php" class="empty-link">
                    Back to My Organization
                </a>
            </div>

        <?php } else { ?>

            <div class="summary-cards">

                <div class="summary-card">
                    <span class="summary-icon"><i class="fa-solid fa-user-group"></i></span>
                    <p class="summary-number"><?php echo $totals["registrations"]; ?></p>
                    <p class="summary-label">Total Registrations</p>
                </div>

                <div class="summary-card">
                    <span class="summary-icon"><i class="fa-solid fa-hourglass-half"></i></span>
                    <p class="summary-number"><?php echo $totals["pending"]; ?></p>
                    <p class="summary-label">Pending Verification</p>
                </div>

                <div class="summary-card">
                    <span class="summary-icon"><i class="fa-regular fa-circle-check"></i></span>
                    <p class="summary-number"><?php echo formatHours($totals["hours"]); ?></p>
                    <p class="summary-label">Verified Hours</p>
                </div>

                <div class="summary-card">
                    <span class="summary-icon"><i class="fa-regular fa-calendar-days"></i></span>
                    <p class="summary-number"><?php echo $totals["corrections"]; ?></p>
                    <p class="summary-label">Correction Requests</p>
                </div>

            </div>


            <section class="panel">

                <form action="applicants.php" method="get">

                    <label class="field-label" for="opportunity-select">Choose Opportunity</label>

                    <div class="select-box">
                        <select name="opportunity" id="opportunity-select" class="select-input" onchange="this.form.submit()">
                            <option value="0">Choose opportunity</option>
                            <?php foreach ($opportunities as $opportunity) { ?>
                                <option value="<?php echo $opportunity["id"]; ?>"
                                        <?php if ($opportunity["id"] == $selectedOpportunityId) { echo "selected"; } ?>>
                                    <?php echo safe($opportunity["title"]); ?>
                                </option>
                            <?php } ?>
                        </select>
                        <i class="fa-solid fa-chevron-up"></i>
                    </div>

                </form>

                <div class="filter-pills">
                    <?php foreach ($statusOptions as $value => $label) { ?>
                        <a href="<?php echo makeVolunteersLink($selectedOpportunityId, $value); ?>"
                           class="filter-pill <?php if ($selectedStatus == $value) { echo "active"; } ?>">
                            <?php echo $label; ?>
                            <?php if ($value == "all") { echo "(" . count($opportunityRecords) . ")"; } ?>
                        </a>
                    <?php } ?>
                </div>

                <h2 class="panel-title">Volunteer Records</h2>

                <?php if (count($visibleRecords) == 0) { ?>
                    <p class="empty-text">No volunteer records found.</p>
                <?php } ?>

                <?php foreach ($visibleRecords as $record) { ?>

                    <?php
                    $recordStatus = getRecordStatus($record);

                    $durationText = "—";
                    if ($record["hours"] > 0) {
                        $durationText = formatHours($record["hours"]);
                    }

                    $applicationStatus = "approved";
                    if (isset($record["application_status"])) {
                        $applicationStatus = $record["application_status"];
                    }

                    $correctionRequested = 0;
                    $correctionReason = "";

                    if (isset($record["correction_requested"])) {
                        $correctionRequested = $record["correction_requested"];
                        $correctionReason = $record["correction_reason"];
                    }

                    $recordOpportunity = null;

                    if (isset($opportunitiesById[$record["opportunity_id"]])) {
                        $recordOpportunity = $opportunitiesById[$record["opportunity_id"]];
                    }

                    if ($durationText == "—" && $recordOpportunity != null && $recordStatus != "absent" && $recordStatus != "excused") {
                        $durationText = formatHours(getExpectedHours($recordOpportunity));
                    }

                    $organizerNotes = "";

                    if (isset($record["organizer_notes"])) {
                        $organizerNotes = $record["organizer_notes"];
                    }

                    $chipClass = "chip-" . $recordStatus;
                    $chipLabel = $statusLabels[$recordStatus];

                    if ($applicationStatus == "pending") {
                        $chipClass = "chip-pending";
                        $chipLabel = "Awaiting Approval";
                    } else if ($recordStatus == "registered") {
                        $chipClass = "chip-approved";
                        $chipLabel = "Approved";
                    }
                    ?>

                    <div class="record-row">

                        <div class="record-top">
                            <div>
                                <h3 class="record-name"><?php echo safe($record["name"]); ?></h3>
                                <p class="record-email"><?php echo safe($record["email"]); ?></p>
                            </div>

                            <span class="chip <?php echo $chipClass; ?>">
                                <?php echo $chipLabel; ?>
                            </span>
                        </div>

                        <div class="record-details">
                            <div>
                                <p class="detail-label">Attendance</p>
                                <p class="detail-value"><?php echo $attendanceLabels[$record["attendance"]]; ?></p>
                            </div>

                            <div class="duration-cell">
                                <div>
                                    <p class="detail-label">Expected Duration</p>
                                    <p class="detail-value"><?php echo $durationText; ?></p>
                                </div>

                                <?php showProfileButton($record, getUserProfile($connection, $record["user_id"])); ?>
                            </div>
                        </div>

                        <?php if ($organizerNotes != "") { ?>
                            <p class="organizer-note">Organizer note: <?php echo safe($organizerNotes); ?></p>
                        <?php } ?>

                        <?php if ($correctionRequested == 1) { ?>

                            <p class="correction-note">Correction requested: <?php echo safe($correctionReason); ?></p>

                            <div class="decision-buttons">
                                <?php showVerifyButton($record, $recordOpportunity, "Confirm &amp; Verify Hours"); ?>
                                <?php showAttendanceForm($record["id"], "keep", "Keep Record", "pill-outline", $selectedOpportunityId, $selectedStatus); ?>
                            </div>

                        <?php } else if ($recordStatus == "verified") { ?>

                            <button type="button" class="pill-button pill-yellow pill-wide" disabled>Confirmed</button>

                        <?php } else if ($recordStatus == "absent") { ?>

                            <button type="button" class="pill-button pill-gray pill-wide" disabled>Marked Absent</button>

                        <?php } else if ($recordStatus == "excused") { ?>

                            <button type="button" class="pill-button pill-gray pill-wide" disabled>Marked Excused</button>

                        <?php } else if ($applicationStatus == "pending") { ?>

                            <div class="decision-buttons">

                                <form action="<?php echo BASE_URL; ?>/backend/form-actions/applicant-status-action.php"
                                      method="post"
                                      class="approve-form"
                                      data-name="<?php echo safe($record["name"]); ?>">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="record_id" value="<?php echo $record["id"]; ?>">
                                    <input type="hidden" name="decision" value="approve">
                                    <input type="hidden" name="opportunity" value="<?php echo $selectedOpportunityId; ?>">
                                    <input type="hidden" name="status" value="<?php echo $selectedStatus; ?>">
                                    <button type="submit" class="pill-button pill-yellow pill-wide">Approve</button>
                                </form>

                                <form action="<?php echo BASE_URL; ?>/backend/form-actions/applicant-status-action.php"
                                      method="post"
                                      class="decline-form"
                                      data-name="<?php echo safe($record["name"]); ?>">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="record_id" value="<?php echo $record["id"]; ?>">
                                    <input type="hidden" name="decision" value="decline">
                                    <input type="hidden" name="opportunity" value="<?php echo $selectedOpportunityId; ?>">
                                    <input type="hidden" name="status" value="<?php echo $selectedStatus; ?>">
                                    <button type="submit" class="pill-button pill-outline pill-wide">Decline</button>
                                </form>

                            </div>

                        <?php } else if (!isReadyForVerification($record)) { ?>

                            <button type="button" class="pill-button pill-dark pill-wide" disabled>
                                Confirm &amp; Verify Hours
                            </button>
                            <p class="available-note">
                                <i class="fa-regular fa-calendar"></i>
                                Available on <?php echo formatDateText($record["activity_date"]); ?>, after the activity
                            </p>

                        <?php } else { ?>

                            <?php showVerifyButton($record, $recordOpportunity, "Confirm &amp; Verify Hours"); ?>

                        <?php } ?>

                    </div>

                <?php } ?>

            </section>

        <?php } ?>

    </main>

</div>


<div class="popup-overlay closed" id="profile-overlay">

    <div class="verify-card profile-card" role="dialog" aria-modal="true" aria-labelledby="profile-name">

        <button type="button" class="manage-close modal-close" id="profile-close" aria-label="Close">
            <i class="fa-regular fa-circle-xmark"></i>
        </button>

        <div class="profile-head">
            <img src="" alt="" class="profile-avatar" id="profile-image">
            <div>
                <h2 class="verify-title" id="profile-name"></h2>
                <p class="verify-subtitle" id="profile-email"></p>
            </div>
        </div>

        <div class="profile-grid">
            <div><p class="verify-label">Phone</p><p class="profile-value" id="profile-phone"></p></div>
            <div><p class="verify-label">Location</p><p class="profile-value" id="profile-location"></p></div>
            <div><p class="verify-label">Member since</p><p class="profile-value" id="profile-joined"></p></div>
            <div><p class="verify-label">Skills</p><p class="profile-value" id="profile-skills"></p></div>
            <div class="profile-wide"><p class="verify-label">Causes</p><p class="profile-value" id="profile-causes"></p></div>
            <div class="profile-wide"><p class="verify-label">About</p><p class="profile-value" id="profile-about"></p></div>
        </div>

    </div>

</div>


<div class="popup-overlay closed" id="verify-overlay">

    <div class="verify-card" role="dialog" aria-modal="true" aria-labelledby="verify-title">

        <button type="button" class="manage-close modal-close" id="verify-close" aria-label="Close">
            <i class="fa-regular fa-circle-xmark"></i>
        </button>

        <h2 class="verify-title" id="verify-title">
            <i class="fa-solid fa-hourglass-half"></i>
            Verify Volunteer Hours
        </h2>

        <p class="verify-subtitle" id="verify-subtitle"></p>

        <form action="<?php echo BASE_URL; ?>/backend/form-actions/attendance-action.php" method="post" id="verify-form">
            <?php echo csrfField(); ?>
            <input type="hidden" name="record_id" id="verify-record-id" value="">
            <input type="hidden" name="opportunity" value="<?php echo $selectedOpportunityId; ?>">
            <input type="hidden" name="status" value="<?php echo safe($selectedStatus); ?>">

            <fieldset class="verify-attendance">
                <legend class="verify-label">Attendance</legend>

                <label class="verify-radio">
                    <input type="radio" name="result" value="present" checked>
                    <span>Present</span>
                </label>

                <label class="verify-radio">
                    <input type="radio" name="result" value="absent">
                    <span>Absent</span>
                </label>

                <label class="verify-radio">
                    <input type="radio" name="result" value="excused">
                    <span>Excused</span>
                </label>
            </fieldset>

            <div class="verify-hours">
                <div>
                    <label class="verify-label" for="verify-expected">Expected Duration</label>
                    <input type="text" id="verify-expected" class="verify-input" value="" readonly>
                </div>

                <div>
                    <label class="verify-label" for="verify-confirmed">Confirmed Hours</label>
                    <input type="number"
                           id="verify-confirmed"
                           name="confirmed_hours"
                           class="verify-input verify-input-muted"
                           min="0.5"
                           max="24"
                           step="0.5"
                           value="">
                </div>
            </div>

            <label class="verify-label" for="verify-notes">Organizer Notes (optional)</label>
            <input type="text"
                   id="verify-notes"
                   name="organizer_notes"
                   class="verify-input verify-input-muted"
                   maxlength="255"
                   placeholder="Add a note if the confirmed hours differ.">

            <button type="submit" class="pill-button pill-yellow pill-wide verify-submit">Confirm &amp; Verify Hours</button>
        </form>

    </div>

</div>


<div class="popup-overlay closed" id="decline-overlay">

    <div class="confirm-card" role="alertdialog" aria-modal="true" aria-labelledby="decline-title" aria-describedby="decline-text">

        <button type="button" class="manage-close modal-close" id="decline-close" aria-label="Close">
            <i class="fa-regular fa-circle-xmark"></i>
        </button>

        <h2 class="confirm-title" id="decline-title">Decline this volunteer?</h2>
        <p class="confirm-text" id="decline-text"></p>

        <div class="confirm-buttons">
            <button type="button" class="pill-button pill-outline confirm-cancel" id="decline-cancel">Cancel</button>
            <button type="button" class="pill-button confirm-submit" id="decline-confirm">Decline</button>
        </div>

    </div>

</div>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/manage-volunteers.js?v=<?php echo filemtime(__DIR__ . "/../../assets/js/manage-volunteers.js"); ?>"></script>

<?php include __DIR__ . "/../../components/footer.php"; ?>