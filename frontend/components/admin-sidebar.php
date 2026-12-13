<?php
$currentPage = basename($_SERVER["PHP_SELF"]);

function getAdminSidebarClass($pageName, $currentPage) {
    if ($pageName == $currentPage) {
        return "sidebar-link active";
    }

    return "sidebar-link";
}

$adminPages = BASE_URL . "/frontend/pages/admin/";

$sidebarCounts = [
    "pending_organizations" => 0,
    "pending_opportunities" => 0,
    "unread_messages" => 0
];

if (isset($adminCounts)) {
    $sidebarCounts = $adminCounts;
}
?>

<aside class="sidebar">

    <p class="sidebar-label">Overview</p>

    <a href="<?php echo $adminPages; ?>dashboard.php"
       class="<?php echo getAdminSidebarClass("dashboard.php", $currentPage); ?>">
        <span class="icon-mask sidebar-svg" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/dashboard.svg')" aria-hidden="true"></span>
        <span>Dashboard</span>
    </a>

    <hr class="sidebar-divider">

    <p class="sidebar-label">Requests</p>

    <a href="<?php echo $adminPages; ?>organization-requests.php"
       class="<?php echo getAdminSidebarClass("organization-requests.php", $currentPage); ?>">
        <span class="icon-mask sidebar-svg" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/clipboard-check.svg')" aria-hidden="true"></span>
        <span>Organization Requests</span>
        <?php if ($sidebarCounts["pending_organizations"] > 0) { ?>
            <span class="sidebar-badge"><?php echo $sidebarCounts["pending_organizations"]; ?></span>
        <?php } ?>
    </a>

    <hr class="sidebar-divider">

    <p class="sidebar-label">Manage</p>

    <a href="<?php echo $adminPages; ?>users.php"
       class="<?php echo getAdminSidebarClass("users.php", $currentPage); ?>">
        <i class="fa-solid fa-user-group sidebar-fa"></i>
        <span>Users</span>
    </a>

    <a href="<?php echo $adminPages; ?>admins.php"
       class="<?php echo getAdminSidebarClass("admins.php", $currentPage); ?>">
        <span class="icon-mask sidebar-svg" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/user-settings.svg')" aria-hidden="true"></span>
        <span>Admins</span>
    </a>

    <a href="<?php echo $adminPages; ?>organizations.php"
       class="<?php echo getAdminSidebarClass("organizations.php", $currentPage); ?>">
        <i class="fa-regular fa-building sidebar-fa"></i>
        <span>Organizations</span>
    </a>

    <a href="<?php echo $adminPages; ?>messages.php"
       class="<?php echo getAdminSidebarClass("messages.php", $currentPage); ?>">
        <span class="icon-mask sidebar-svg" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/mail.svg')" aria-hidden="true"></span>
        <span>Messages</span>
        <?php if ($sidebarCounts["unread_messages"] > 0) { ?>
            <span class="sidebar-badge"><?php echo $sidebarCounts["unread_messages"]; ?></span>
        <?php } ?>
    </a>

    <hr class="sidebar-divider">

    <a href="<?php echo BASE_URL; ?>/backend/form-actions/logout-action.php?csrf_token=<?php echo getCsrfToken(); ?>" class="sidebar-link logout-link">
        <span class="icon-mask sidebar-icon" style="--icon: url('<?php echo BASE_URL; ?>/frontend/assets/icons/arrow-end-from-line.svg')" aria-hidden="true"></span>
        <span>Log Out</span>
    </a>

</aside>