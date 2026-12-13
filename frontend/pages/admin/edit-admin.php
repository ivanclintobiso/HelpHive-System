<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
include __DIR__ . "/../../../backend/access-control/admin-required.php";

// Add and Edit Admin now open as pop-ups on the Admins page.
header("Location: " . BASE_URL . "/frontend/pages/admin/admins.php");
exit;
