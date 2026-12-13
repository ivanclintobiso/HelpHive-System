<?php
date_default_timezone_set("Asia/Manila");
define("ERROR_DEBUG_MODE", false);

ini_set("display_errors", 0);
ini_set("display_startup_errors", 0);
ini_set("log_errors", 0);
error_reporting(E_ALL);

ob_start();

$errorAlreadyShown = false;


function getErrorTypes() {
    $types = [
        "database" => [
            "code" => "503",
            "icon" => "fa-solid fa-database",
            "title" => "Database connection problem",
            "message" => "HelpHive could not reach its database. The database may be turned off or still starting. Please try again in a few minutes."
        ],
        "query" => [
            "code" => "500",
            "icon" => "fa-solid fa-table-list",
            "title" => "Database request failed",
            "message" => "The database could not finish this request. The data may be missing or set up incorrectly. Please try again later."
        ],
        "missing-file" => [
            "code" => "500",
            "icon" => "fa-regular fa-file-circle-question",
            "title" => "A required file is missing",
            "message" => "This page needs a file that cannot be found. Please try again later."
        ],
        "code" => [
            "code" => "500",
            "icon" => "fa-solid fa-code",
            "title" => "This page has a code problem",
            "message" => "There is a mistake in the page code, so it cannot be shown right now. Please try again later."
        ],
        "server" => [
            "code" => "500",
            "icon" => "fa-solid fa-triangle-exclamation",
            "title" => "Something went wrong",
            "message" => "An unexpected problem happened on our side. Please try again in a few minutes."
        ],
        "not-found" => [
            "code" => "404",
            "icon" => "fa-solid fa-magnifying-glass",
            "title" => "Page not found",
            "message" => "The page you are looking for does not exist or may have been moved."
        ],
        "forbidden" => [
            "code" => "403",
            "icon" => "fa-solid fa-lock",
            "title" => "Access denied",
            "message" => "You do not have permission to open this page."
        ],
        "bad-request" => [
            "code" => "405",
            "icon" => "fa-solid fa-ban",
            "title" => "This page cannot be opened this way",
            "message" => "The request was not allowed. Please go back and use the buttons on the page."
        ]
    ];

    return $types;
}


function getErrorTypeFromThrowable($error) {
    $text = $error->getMessage();

    if ($error instanceof ParseError || $error instanceof CompileError) {
        return "code";
    }

    if ($error instanceof mysqli_sql_exception) {
        return "query";
    }

    if (stripos($text, "Failed opening required") !== false || stripos($text, "Failed opening") !== false) {
        return "missing-file";
    }

    if (stripos($text, "failed to open stream") !== false || stripos($text, "No such file") !== false) {
        return "missing-file";
    }

    if (stripos($text, "on bool") !== false || stripos($text, "on false") !== false || stripos($text, "mysqli") !== false) {
        return "query";
    }

    return "server";
}


function getErrorTypeFromMessage($text, $number) {
    if ($number == E_PARSE || $number == E_COMPILE_ERROR || $number == E_CORE_ERROR) {
        return "code";
    }

    if (stripos($text, "Failed opening required") !== false || stripos($text, "Failed opening") !== false) {
        return "missing-file";
    }

    if (stripos($text, "on bool") !== false || stripos($text, "on false") !== false || stripos($text, "mysqli") !== false) {
        return "query";
    }

    return "server";
}


function makeErrorReference() {
    return strtoupper(substr(md5(uniqid("", true)), 0, 8));
}


function writeErrorLog($reference, $type, $message, $file, $line) {
    $folder = __DIR__ . "/../logs/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $address = "";

    if (isset($_SERVER["REQUEST_URI"])) {
        $address = $_SERVER["REQUEST_URI"];
    }

    $logLine = date("Y-m-d H:i:s")
        . " | " . $reference
        . " | " . $type
        . " | " . $message
        . " | " . $file . ":" . $line
        . " | " . $address
        . "\n";

    file_put_contents($folder . "error-log.txt", $logLine, FILE_APPEND);
}


function showErrorPage($type, $message = "", $file = "", $line = 0) {
    global $errorAlreadyShown;

    if ($errorAlreadyShown) {
        return;
    }

    $errorAlreadyShown = true;

    $types = getErrorTypes();

    if (!isset($types[$type])) {
        $type = "server";
    }

    $reference = makeErrorReference();

    if ($message != "") {
        writeErrorLog($reference, $type, $message, $file, $line);
    }

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        http_response_code((int) $types[$type]["code"]);
        header("Content-Type: text/html; charset=UTF-8");
        header("Cache-Control: no-store");
    }

    $errorInfo = $types[$type];
    $errorInfo["reference"] = "";

    if ($message != "") {
        $errorInfo["reference"] = $reference;
    }

    $errorInfo["details"] = "";

    if (ERROR_DEBUG_MODE && $message != "") {
        $errorInfo["details"] = $message . " (" . basename($file) . ":" . $line . ")";
    }

    include __DIR__ . "/../../frontend/components/error-page.php";
    exit;
}


function handleUncaughtError($error) {
    showErrorPage(
        getErrorTypeFromThrowable($error),
        get_class($error) . ": " . $error->getMessage(),
        $error->getFile(),
        $error->getLine()
    );
}


function handleWarning($number, $message, $file, $line) {
    if (!(error_reporting() & $number)) {
        return true;
    }

    if (stripos($message, "failed to open stream") !== false && stripos($message, "include") !== false) {
        showErrorPage("missing-file", $message, $file, $line);
    }

    writeErrorLog("-", "warning", $message, $file, $line);

    return true;
}


function handleShutdown() {
    $lastError = error_get_last();

    if ($lastError == null) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];

    if (!in_array($lastError["type"], $fatalTypes)) {
        return;
    }

    showErrorPage(
        getErrorTypeFromMessage($lastError["message"], $lastError["type"]),
        $lastError["message"],
        $lastError["file"],
        $lastError["line"]
    );
}


set_exception_handler("handleUncaughtError");
set_error_handler("handleWarning");
register_shutdown_function("handleShutdown");

include_once __DIR__ . "/csrf-protection.php";
