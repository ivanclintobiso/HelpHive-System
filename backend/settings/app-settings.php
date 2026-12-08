<?php
define("BASE_URL", "");

define("TEST_ACCOUNT_ENABLED", true);
define("TEST_ACCOUNT_EMAIL", "test@gmail.com");
define("TEST_ACCOUNT_PASSWORD", "test123");
define("TEST_ACCOUNT_ID", 999999);
define("TEST_ACCOUNT_HAS_APPLICATIONS", false);
define("TEST_ACCOUNT_HAS_ORGANIZATION", true);

define("TEST_ACCOUNT_HAS_NOTIFICATIONS", true);

define("TEST_BANNED_EMAIL", "testbanned@gmail.com");
define("TEST_BANNED_PASSWORD", "testbanned123");
define("TEST_BANNED_ID", 999997);
define("TEST_BANNED_REASON", "You posted messages that broke the HelpHive community rules.");

define("TEST_ADMIN_EMAIL", "testadmin@gmail.com");
define("TEST_ADMIN_PASSWORD", "testadmin123");
define("TEST_ADMIN_ID", 999998);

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
