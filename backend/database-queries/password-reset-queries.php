<?php
include_once __DIR__ . "/../settings/mail-helper.php";


function isTestEmail($email) {
    if (!TEST_ACCOUNT_ENABLED) {
        return false;
    }

    $testEmails = [
        strtolower(TEST_ACCOUNT_EMAIL),
        strtolower(TEST_ADMIN_EMAIL),
        strtolower(TEST_BANNED_EMAIL)
    ];

    return in_array(strtolower($email), $testEmails);
}


function makeResetCode() {
    return str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);
}


function maskEmail($email) {
    $parts = explode("@", $email);

    if (count($parts) != 2) {
        return $email;
    }

    $name = $parts[0];

    if (strlen($name) <= 2) {
        return substr($name, 0, 1) . "***@" . $parts[1];
    }

    return substr($name, 0, 2) . "***@" . $parts[1];
}


function sendResetEmail($email, $code) {
    $subject = "Your HelpHive password reset code";

    $body = "Hello,\n\n";
    $body = $body . "Your HelpHive password reset code is: " . $code . "\n\n";
    $body = $body . "This code expires in " . RESET_CODE_MINUTES . " minutes.\n";
    $body = $body . "If you did not ask for this, you can ignore this email.\n\n";
    $body = $body . "HelpHive";

    return sendEmail($email, $subject, $body);
}


function saveResetRequest($connection, $email, $code) {
    $codeHash = password_hash($code, PASSWORD_DEFAULT);
    $createdAt = date("Y-m-d H:i:s");
    $expiresAt = date("Y-m-d H:i:s", time() + RESET_CODE_MINUTES * 60);

    if ($connection == null) {
        $_SESSION["test_reset_request"] = [
            "email" => strtolower($email),
            "code_hash" => $codeHash,
            "attempts" => 0,
            "expires_at" => $expiresAt,
            "created_at" => $createdAt
        ];

        return true;
    }

    deleteResetRequests($connection, $email);

    $sql = "INSERT INTO password_resets (email, code_hash, expires_at, created_at) VALUES (?, ?, ?, ?)";

    $statement = $connection->prepare($sql);
    $statement->bind_param("ssss", $email, $codeHash, $expiresAt, $createdAt);

    return $statement->execute();
}


function getResetRequest($connection, $email) {
    if ($connection == null) {
        if (!isset($_SESSION["test_reset_request"])) {
            return null;
        }

        if ($_SESSION["test_reset_request"]["email"] != strtolower($email)) {
            return null;
        }

        return $_SESSION["test_reset_request"];
    }

    $sql = "SELECT id, code_hash, attempts, expires_at, created_at
            FROM password_resets
            WHERE email = ?
            ORDER BY id DESC
            LIMIT 1";

    $statement = $connection->prepare($sql);
    $statement->bind_param("s", $email);
    $statement->execute();

    $result = $statement->get_result();

    return $result->fetch_assoc();
}


function addResetAttempt($connection, $email) {
    if ($connection == null) {
        $_SESSION["test_reset_request"]["attempts"] = $_SESSION["test_reset_request"]["attempts"] + 1;
        return true;
    }

    $sql = "UPDATE password_resets SET attempts = attempts + 1 WHERE email = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("s", $email);

    return $statement->execute();
}


function deleteResetRequests($connection, $email) {
    if ($connection == null) {
        unset($_SESSION["test_reset_request"]);
        return true;
    }

    $sql = "DELETE FROM password_resets WHERE email = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("s", $email);

    return $statement->execute();
}
