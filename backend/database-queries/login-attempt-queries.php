<?php

function getFailedLoginTimes($connection, $email) {
    $email = strtolower($email);
    $windowStart = time() - LOGIN_LOCK_MINUTES * 60;

    if ($connection == null) {
        $times = [];

        if (isset($_SESSION["test_failed_logins"][$email])) {
            foreach ($_SESSION["test_failed_logins"][$email] as $time) {
                if ($time >= $windowStart) {
                    $times[] = $time;
                }
            }
        }

        return $times;
    }

    $sql = "SELECT UNIX_TIMESTAMP(attempted_at) AS attempt_time
            FROM login_attempts
            WHERE email = ? AND attempted_at >= ?
            ORDER BY attempted_at ASC";

    $statement = $connection->prepare($sql);

    if (!$statement) {
        return [];
    }

    $windowText = date("Y-m-d H:i:s", $windowStart);
    $statement->bind_param("ss", $email, $windowText);
    $statement->execute();

    $result = $statement->get_result();

    $times = [];

    while ($row = $result->fetch_assoc()) {
        $times[] = (int) $row["attempt_time"];
    }

    return $times;
}


function isLoginLocked($connection, $email) {
    $times = getFailedLoginTimes($connection, $email);

    if (count($times) >= MAX_LOGIN_ATTEMPTS) {
        return true;
    }

    return false;
}


function getLoginLockMinutesLeft($connection, $email) {
    $times = getFailedLoginTimes($connection, $email);

    if (count($times) == 0) {
        return 0;
    }

    $unlockTime = $times[0] + LOGIN_LOCK_MINUTES * 60;
    $secondsLeft = $unlockTime - time();

    if ($secondsLeft < 60) {
        return 1;
    }

    return (int) ceil($secondsLeft / 60);
}


function addFailedLogin($connection, $email) {
    $email = strtolower($email);

    if ($connection == null) {
        $_SESSION["test_failed_logins"][$email][] = time();
        return true;
    }

    $sql = "INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)";

    $statement = $connection->prepare($sql);

    if (!$statement) {
        return false;
    }

    $ipAddress = "";

    if (isset($_SERVER["REMOTE_ADDR"])) {
        $ipAddress = $_SERVER["REMOTE_ADDR"];
    }

    $statement->bind_param("ss", $email, $ipAddress);

    return $statement->execute();
}


function clearFailedLogins($connection, $email) {
    $email = strtolower($email);

    if ($connection == null) {
        unset($_SESSION["test_failed_logins"][$email]);
        return true;
    }

    $sql = "DELETE FROM login_attempts WHERE email = ?";

    $statement = $connection->prepare($sql);

    if (!$statement) {
        return false;
    }

    $statement->bind_param("s", $email);

    return $statement->execute();
}
