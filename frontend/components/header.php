<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . "/../../backend/settings/app-settings.php";

$cssVersion = time();

if (!isset($pageCss)) {
    $pageCss = "";
}

$currentPage = basename($_SERVER["PHP_SELF"]);

$isLoggedIn = false;
if (isset($_SESSION["user_id"])) {
    $isLoggedIn = true;
}

$isAdminUser = false;
if ($isLoggedIn && isset($_SESSION["role"]) && $_SESSION["role"] == "admin") {
    $isAdminUser = true;
}

if ($isAdminUser && strpos($_SERVER["PHP_SELF"], "/pages/admin/") === false) {
    header("Location: " . BASE_URL . "/frontend/pages/admin/dashboard.php");
    exit;
}

$logoLink = BASE_URL . "/frontend/pages/home.php";

if ($isAdminUser) {
    $logoLink = BASE_URL . "/frontend/pages/admin/dashboard.php";
}

$adminBellCount = 0;

if ($isAdminUser) {
    if (!isset($adminCounts)) {
        include_once __DIR__ . "/../../backend/settings/connection-with-test-mode.php";
        include_once __DIR__ . "/../../backend/database-queries/admin-queries.php";

        $adminCounts = getAdminCounts($connection);
    }

    $adminBellCount = $adminCounts["total"];
}

$isBanned = false;
$banReason = "";

if ($isLoggedIn && isset($_SESSION["is_banned"]) && $_SESSION["is_banned"] == true) {
    $isBanned = true;

    if (isset($_SESSION["ban_reason"])) {
        $banReason = $_SESSION["ban_reason"];
    }
}

$profileImageName = "profile1-defaultrandomprofile.png";

if (isset($_SESSION["profile_image"])) {
    $profileImageName = $_SESSION["profile_image"];
}

$profileImageFile = __DIR__ . "/../assets/images/" . $profileImageName;

$exploreGroups = [];
$accountGroups = [];

if ($isAdminUser) {
    $exploreGroups[] = [
        "label" => "Overview",
        "items" => [
            ["Dashboard", BASE_URL . "/frontend/pages/admin/dashboard.php", "analytics-increase.svg"]
        ]
    ];

    $exploreGroups[] = [
        "label" => "Requests",
        "items" => [
            ["Organization Requests", BASE_URL . "/frontend/pages/admin/organization-requests.php", "buildings.svg"],
            ["Opportunity Requests", BASE_URL . "/frontend/pages/admin/opportunity-requests.php", "clipboard-list.svg"]
        ]
    ];

    $exploreGroups[] = [
        "label" => "Manage",
        "items" => [
            ["Users", BASE_URL . "/frontend/pages/admin/users.php", "user-background.svg"],
            ["Admins", BASE_URL . "/frontend/pages/admin/admins.php", "user.svg"],
            ["Opportunities", BASE_URL . "/frontend/pages/admin/opportunities.php", "calendar-check.svg"],
            ["Organizations", BASE_URL . "/frontend/pages/admin/organizations.php", "buildings.svg"],
            ["Messages", BASE_URL . "/frontend/pages/admin/messages.php", "bell.svg"]
        ]
    ];
} else {
    $exploreGroups[] = [
        "label" => "",
        "items" => [
            ["Home", BASE_URL . "/frontend/pages/home.php", "house.svg"],
            ["Search Opportunities", BASE_URL . "/frontend/pages/search.php", "search.svg"],
            ["Register Organization", BASE_URL . "/frontend/pages/organization/organization-intro.php", "buildings.svg"]
        ]
    ];
}

if ($isLoggedIn) {
    $accountGroups[] = [
        "label" => "My Activities",
        "items" => [
            ["Saved Opportunities", BASE_URL . "/frontend/pages/volunteer/saved-opportunities.php", "bookmark.svg"],
            ["My Applications", BASE_URL . "/frontend/pages/volunteer/my-applications.php", "clipboard-list.svg"]
        ]
    ];

    $accountGroups[] = [
        "label" => "Organization",
        "items" => [
            ["My Organization", BASE_URL . "/frontend/pages/organization/my-organization.php", "buildings.svg"],
            ["Post an Opportunity", BASE_URL . "/frontend/pages/organization/publish-opportunity.php", "calendar-plus.svg"],
            ["Manage Volunteers & Hours", BASE_URL . "/frontend/pages/organization/applicants.php", "user-background.svg"],
            ["Participation Reports", BASE_URL . "/frontend/pages/organization/reports.php", "analytics-increase.svg"]
        ]
    ];

    $accountGroups[] = [
        "label" => "Account",
        "items" => [
            ["My Profile", BASE_URL . "/frontend/pages/volunteer/my-profile.php", "user.svg"],
            ["Notifications", BASE_URL . "/frontend/pages/volunteer/notifications.php", "bell.svg"],
            ["Account Settings", BASE_URL . "/frontend/pages/volunteer/account-settings.php", "settings.svg"]
        ]
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpHive</title>
    <meta name="csrf-token" content="<?php echo getCsrfToken(); ?>">

    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>/frontend/assets/images/logo/HelpHive%20Symbol.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/frontend/assets/css/global.css?v=<?php echo $cssVersion; ?>">

    <?php if (!$isLoggedIn) { ?>
        <link rel="stylesheet" href="<?php echo BASE_URL; ?>/frontend/assets/css/pages/auth.css?v=<?php echo $cssVersion; ?>">
    <?php } ?>

    <?php if ($isLoggedIn) { ?>
        <link rel="stylesheet" href="<?php echo BASE_URL; ?>/frontend/assets/css/profile-menu.css?v=<?php echo $cssVersion; ?>">
    <?php } ?>

    <?php if ($pageCss != "") { ?>
        <link rel="stylesheet" href="<?php echo BASE_URL; ?>/frontend/assets/css/pages/<?php echo $pageCss; ?>.css?v=<?php echo $cssVersion; ?>">
    <?php } ?>

    <?php if (isset($extraCss)) { ?>
        <?php foreach ($extraCss as $extraFile) { ?>
            <link rel="stylesheet" href="<?php echo BASE_URL; ?>/frontend/assets/css/<?php echo $extraFile; ?>.css?v=<?php echo $cssVersion; ?>">
        <?php } ?>
    <?php } ?>
</head>
<body>

<header class="site-header">

    <div class="header-left">
        <a href="<?php echo $logoLink; ?>" class="header-logo">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/logo-home-page.png" alt="HelpHive logo">
        </a>

        <?php if ($isAdminUser) { ?>

            <nav class="header-nav">
                <a href="<?php echo BASE_URL; ?>/frontend/pages/admin/dashboard.php"
                   class="<?php if ($currentPage == "dashboard.php") { echo "active"; } ?>">
                    Dashboard
                </a>
            </nav>

        <?php } else { ?>

            <nav class="header-nav">
                <a href="<?php echo BASE_URL; ?>/frontend/pages/home.php"
                   class="<?php if ($currentPage == "home.php") { echo "active"; } ?>">
                    Home
                </a>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/search.php"
                   class="<?php if ($currentPage == "search.php") { echo "active"; } ?>">
                    Search Opportunities
                </a>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/organization-intro.php"
                   class="<?php if ($currentPage == "organization-intro.php" || $currentPage == "register-organization.php") { echo "active"; } ?>">
                    Register Organization
                </a>
            </nav>

        <?php } ?>
    </div>

    <div class="header-right">

        <?php if ($isAdminUser) { ?>

            <?php include __DIR__ . "/admin-bell.php"; ?>

            <a href="<?php echo BASE_URL; ?>/backend/form-actions/logout-action.php?csrf_token=<?php echo getCsrfToken(); ?>" class="header-auth-link logout-link">Log Out</a>

        <?php } else if ($isLoggedIn) { ?>

            <?php if (!$isBanned) { ?>
                <?php include __DIR__ . "/user-bell.php"; ?>
            <?php } ?>

            <div class="profile-menu" id="profile-menu">

                <button type="button" class="profile-button" id="profile-button">

                    <?php if (file_exists($profileImageFile)) { ?>
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/images/<?php echo $profileImageName; ?>"
                             alt="Profile picture"
                             class="profile-photo">
                    <?php } else { ?>
                        <span class="profile-photo profile-photo-empty"></span>
                    <?php } ?>

                    <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/user.svg" alt="" class="profile-user-icon">

                    <span class="profile-label">Profile</span>
                    <span class="profile-arrow"></span>
                </button>

                <div class="profile-dropdown">

                    <p class="menu-label">My Activities</p>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/saved-opportunities.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/bookmark.svg" alt="" class="menu-icon">
                        <span>Saved Opportunities</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/my-applications.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/clipboard-list.svg" alt="" class="menu-icon">
                        <span>My Applications</span>
                    </a>

                    <p class="menu-label">Organization</p>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/my-organization.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/buildings.svg" alt="" class="menu-icon">
                        <span>My Organization</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/publish-opportunity.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/calendar-plus.svg" alt="" class="menu-icon">
                        <span>Post an Opportunity</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/applicants.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/user-background.svg" alt="" class="menu-icon">
                        <span>Manage Volunteers &amp; Hours</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/organization/reports.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/analytics-increase.svg" alt="" class="menu-icon">
                        <span>Participation Reports</span>
                    </a>

                    <p class="menu-label">Account</p>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/my-profile.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/user.svg" alt="" class="menu-icon">
                        <span>My Profile</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/notifications.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/bell.svg" alt="" class="menu-icon">
                        <span>Notifications</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/account-settings.php" class="menu-item">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/settings.svg" alt="" class="menu-icon">
                        <span>Account Settings</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/backend/form-actions/logout-action.php?csrf_token=<?php echo getCsrfToken(); ?>" class="menu-item menu-logout logout-link">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/arrow-end-from-line.svg" alt="" class="menu-icon">
                        <span>Log Out</span>
                    </a>

                </div>

            </div>

        <?php } else { ?>

            <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/login.php" class="header-auth-link open-login">Log In</a>
            <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/signup.php" class="header-auth-link open-signup">Sign Up</a>

        <?php } ?>

        <button type="button" class="mobile-menu-button" id="mobile-menu-button" aria-label="Open menu" aria-expanded="false">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/menu-burger.svg" alt="">
        </button>

    </div>

</header>

<div class="mobile-drawer-overlay" id="mobile-drawer-overlay"></div>

<nav class="mobile-drawer" id="mobile-drawer" aria-hidden="true" data-mode="browse">

    <div class="mobile-drawer-head">
        <span class="mobile-drawer-title" id="mobile-drawer-title">Explore</span>
        <button type="button" class="mobile-drawer-close" id="mobile-drawer-close" aria-label="Close menu">&times;</button>
    </div>

    <div class="mobile-drawer-content" id="mobile-drawer-browse">

        <?php foreach ($exploreGroups as $group) { ?>
            <?php if ($group["label"] != "") { ?>
                <p class="mobile-drawer-label"><?php echo $group["label"]; ?></p>
            <?php } ?>

            <?php foreach ($group["items"] as $item) { ?>
                <a href="<?php echo $item[1]; ?>" class="mobile-drawer-link">
                    <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/<?php echo $item[2]; ?>" alt="" class="mobile-drawer-icon">
                    <span><?php echo $item[0]; ?></span>
                </a>
            <?php } ?>
        <?php } ?>

        <?php if (!$isLoggedIn) { ?>
            <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/login.php" class="mobile-drawer-link open-login">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/user.svg" alt="" class="mobile-drawer-icon">
                <span>Log In</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/signup.php" class="mobile-drawer-link open-signup">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/user-background.svg" alt="" class="mobile-drawer-icon">
                <span>Sign Up</span>
            </a>
        <?php } ?>

    </div>

    <div class="mobile-drawer-content" id="mobile-drawer-profile">

        <?php foreach ($accountGroups as $group) { ?>
            <p class="mobile-drawer-label"><?php echo $group["label"]; ?></p>

            <?php foreach ($group["items"] as $item) { ?>
                <a href="<?php echo $item[1]; ?>" class="mobile-drawer-link">
                    <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/<?php echo $item[2]; ?>" alt="" class="mobile-drawer-icon">
                    <span><?php echo $item[0]; ?></span>
                </a>
            <?php } ?>
        <?php } ?>

        <?php if ($isLoggedIn) { ?>
            <a href="<?php echo BASE_URL; ?>/backend/form-actions/logout-action.php?csrf_token=<?php echo getCsrfToken(); ?>" class="mobile-drawer-link mobile-drawer-logout logout-link">
                <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/arrow-end-from-line.svg" alt="" class="mobile-drawer-icon">
                <span>Log Out</span>
            </a>
        <?php } ?>

    </div>

</nav>

<?php
if (!$isLoggedIn) {
    include __DIR__ . "/auth-modal.php";
}

if ($isLoggedIn) {
    include __DIR__ . "/logout-modal.php";
}

if ($isLoggedIn && isset($_SESSION["signup_success"])) {
    unset($_SESSION["signup_success"]);
    include __DIR__ . "/signup-success.php";
}

if ($isLoggedIn && !$isAdminUser) {
?>
    <script src="<?php echo BASE_URL; ?>/frontend/assets/js/profile-menu.js"></script>
<?php
}

if ($isLoggedIn && !$isAdminUser && !$isBanned) {
?>
    <script src="<?php echo BASE_URL; ?>/frontend/assets/js/user-bell.js"></script>
<?php
}

if ($isBanned) {
    include __DIR__ . "/ban-modal.php";
}

if ($isAdminUser) {
?>
    <script src="<?php echo BASE_URL; ?>/frontend/assets/js/admin-bell.js"></script>
<?php
}
?>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/mobile-nav.js"></script>