<?php
// All dates and times in HelpHive are Philippine time (PHT, UTC+8).
define("APP_TIMEZONE", "Asia/Manila");
define("APP_DB_TIME_OFFSET", "+08:00");
date_default_timezone_set(APP_TIMEZONE);

define("BASE_URL", "/helphive_ui_updates");

define("SEND_REAL_EMAIL", true);
define("MAIL_HOST", "smtp.gmail.com");
define("MAIL_PORT", 587);
define("MAIL_FROM_NAME", "HelpHive");
define("RESET_CODE_MINUTES", 10);
define("RESET_RESEND_SECONDS", 60);
define("RESET_MAX_ATTEMPTS", 3);

define("MAX_LOGIN_ATTEMPTS", 5);
define("LOGIN_LOCK_MINUTES", 15);

#define("GOOGLE_REDIRECT_URI", "http://help-hive-system.test/backend/form-actions/google-callback-action.php");
define("GOOGLE_REDIRECT_URI", "http://localhost:8000/backend/form-actions/google-callback-action.php");

if (file_exists(__DIR__ . "/private-settings.php")) {
    include_once __DIR__ . "/private-settings.php";
}

if (!defined("DB_HOST")) {
    define("DB_HOST", "localhost");
}

if (!defined("DB_USER")) {
    define("DB_USER", "root");
}

if (!defined("DB_PASSWORD")) {
    define("DB_PASSWORD", "");
}

if (!defined("DB_NAME")) {
    define("DB_NAME", "helphive");
}

if (!defined("MAIL_USERNAME")) {
    define("MAIL_USERNAME", "");
}

if (!defined("MAIL_APP_PASSWORD")) {
    define("MAIL_APP_PASSWORD", "");
}

if (!defined("GOOGLE_CLIENT_ID")) {
    define("GOOGLE_CLIENT_ID", "");
}

if (!defined("GOOGLE_CLIENT_SECRET")) {
    define("GOOGLE_CLIENT_SECRET", "");
}
