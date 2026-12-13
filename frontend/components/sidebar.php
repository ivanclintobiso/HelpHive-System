<?php
$currentPage = basename($_SERVER["PHP_SELF"]);

function getSidebarClass($pageName, $currentPage) {
    if ($pageName == $currentPage) {
        return "sidebar-link active";
    }

    return "sidebar-link";
}
?>

<aside class="sidebar">

    <p class="sidebar-label">My Activities</p>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/saved-opportunities.php"
       class="<?php echo getSidebarClass("saved-opportunities.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/bookmark.svg')" aria-hidden="true"></span>
        <span>Saved Opportunities</span>
    </a>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/my-applications.php"
       class="<?php echo getSidebarClass("my-applications.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/clipboard-list.svg')" aria-hidden="true"></span>
        <span>My Applications</span>
    </a>

    <hr class="sidebar-divider">

    <p class="sidebar-label">Organization</p>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/my-organization.php"
       class="<?php echo getSidebarClass("my-organization.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/buildings.svg')" aria-hidden="true"></span>
        <span>My Organization</span>
    </a>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/publish-opportunity.php"
       class="<?php echo getSidebarClass("publish-opportunity.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/calendar-plus.svg')" aria-hidden="true"></span>
        <span>Post an Opportunity</span>
    </a>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/applicants.php"
       class="<?php echo getSidebarClass("applicants.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/user-background.svg')" aria-hidden="true"></span>
        <span>Manage Volunteers &amp; Hours</span>
    </a>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/reports.php"
       class="<?php echo getSidebarClass("reports.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/analytics-increase.svg')" aria-hidden="true"></span>
        <span>Participation Reports</span>
    </a>

    <hr class="sidebar-divider">

    <p class="sidebar-label">Account</p>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/my-profile.php"
       class="<?php echo getSidebarClass("my-profile.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/user.svg')" aria-hidden="true"></span>
        <span>My Profile</span>
    </a>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/notifications.php"
       class="<?php echo getSidebarClass("notifications.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/bell.svg')" aria-hidden="true"></span>
        <span>Notifications</span>
    </a>

    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/account-settings.php"
       class="<?php echo getSidebarClass("account-settings.php", $currentPage); ?>">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/settings.svg')" aria-hidden="true"></span>
        <span>Account Settings</span>
    </a>

    <hr class="sidebar-divider">

    <a href="<?php echo BASE_URL; ?>/backend/form-actions/logout-action.php?csrf_token=<?php echo getCsrfToken(); ?>" class="sidebar-link logout-link">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/arrow-end-from-line.svg')" aria-hidden="true"></span>
        <span>Log Out</span>
    </a>

</aside>