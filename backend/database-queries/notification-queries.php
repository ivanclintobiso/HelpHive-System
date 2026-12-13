<?php
include_once __DIR__ . "/../settings/mail-helper.php";


function getNotificationFullTime($dateText) {
    return date("M j, Y \\a\\t g:i A", strtotime($dateText));
}


// Shows when a notification arrived, e.g. "5 minutes ago · 3:25 PM" or
// "Dec 8, 2026 at 9:10 AM" for older ones.
function getNotificationTimeText($dateText) {
    $createdAt = strtotime($dateText);

    if ($createdAt === false) {
        return "";
    }

    $seconds = max(0, time() - $createdAt);
    $clockText = date("g:i A", $createdAt);

    if ($seconds < 60) {
        return "Just now · " . $clockText;
    }

    if ($seconds < 3600) {
        $minutes = floor($seconds / 60);
        $label = $minutes == 1 ? "1 minute ago" : $minutes . " minutes ago";

        return $label . " · " . $clockText;
    }

    if ($seconds < 86400) {
        $hours = floor($seconds / 3600);
        $label = $hours == 1 ? "1 hour ago" : $hours . " hours ago";

        return $label . " · " . $clockText;
    }

    if (date("Y-m-d", $createdAt) == date("Y-m-d", strtotime("-1 day"))) {
        return "Yesterday at " . $clockText;
    }

    return getNotificationFullTime($dateText);
}


function getTestNotifications() {
    if (!isset($_SESSION["test_notifications"])) {
        $_SESSION["test_notifications"] = [];
    }

    return $_SESSION["test_notifications"];
}


function getNextTestNotificationId($notifications) {
    $highestId = 0;

    foreach ($notifications as $notification) {
        if ($notification["id"] > $highestId) {
            $highestId = $notification["id"];
        }
    }

    return $highestId + 1;
}


function createNotification($connection, $userId, $type, $title, $message) {
    if ($connection == null) {
        $notifications = getTestNotifications();

        array_unshift($notifications, [
            "id" => getNextTestNotificationId($notifications),
            "type" => $type,
            "title" => $title,
            "message" => $message,
            "is_read" => 0,
            "created_at" => date("Y-m-d H:i:s")
        ]);

        $_SESSION["test_notifications"] = $notifications;

        return true;
    }

    $sql = "INSERT INTO notifications (user_id, type, title, message) VALUES (?, ?, ?, ?)";

    $statement = $connection->prepare($sql);
    $statement->bind_param("isss", $userId, $type, $title, $message);

    $isSaved = $statement->execute();

    if ($isSaved) {
        sendNotificationEmail($connection, $userId, $title, $message);
    }

    return $isSaved;
}


function sendNotificationEmail($connection, $userId, $title, $message) {
    if (!SEND_REAL_EMAIL) {
        return false;
    }

    $sql = "SELECT first_name, email, email_notifications FROM users WHERE id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    $statement->execute();

    $result = $statement->get_result();
    $user = $result->fetch_assoc();

    if ($user == null) {
        return false;
    }

    if ($user["email_notifications"] != 1) {
        return false;
    }

    $body = "Hello " . $user["first_name"] . ",\n\n";
    $body = $body . $message . "\n\n";
    $body = $body . "You can see all your notifications when you log in to HelpHive.\n";
    $body = $body . "To stop getting these emails, turn off email notifications in your account settings.\n\n";
    $body = $body . "HelpHive";

    return sendEmail($user["email"], "HelpHive: " . $title, $body);
}


function getMyNotifications($connection, $userId) {
    if ($connection == null) {
        return getTestNotifications();
    }

    $sql = "SELECT id, type, title, message, is_read, created_at
            FROM notifications
            WHERE user_id = ?
            ORDER BY created_at DESC, id DESC";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    $statement->execute();

    $result = $statement->get_result();

    $notifications = [];

    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }

    return $notifications;
}


function markAllNotificationsRead($connection, $userId) {
    if ($connection == null) {
        $notifications = getTestNotifications();

        for ($i = 0; $i < count($notifications); $i++) {
            $notifications[$i]["is_read"] = 1;
        }

        $_SESSION["test_notifications"] = $notifications;

        return true;
    }

    $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);

    return $statement->execute();
}


function markNotificationRead($connection, $userId, $notificationId) {
    if ($connection == null) {
        $notifications = getTestNotifications();

        for ($i = 0; $i < count($notifications); $i++) {
            if ($notifications[$i]["id"] == $notificationId) {
                $notifications[$i]["is_read"] = 1;
            }
        }

        $_SESSION["test_notifications"] = $notifications;

        return true;
    }

    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("ii", $notificationId, $userId);

    return $statement->execute();
}


function deleteNotification($connection, $userId, $notificationId) {
    if ($connection == null) {
        $notifications = getTestNotifications();
        $keptNotifications = [];

        foreach ($notifications as $notification) {
            if ($notification["id"] != $notificationId) {
                $keptNotifications[] = $notification;
            }
        }

        $_SESSION["test_notifications"] = $keptNotifications;

        return true;
    }

    $sql = "DELETE FROM notifications WHERE id = ? AND user_id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("ii", $notificationId, $userId);

    return $statement->execute();
}


function getApplicationUserId($connection, $applicationId) {
    if ($connection == null) {
        return 0;
    }

    $sql = "SELECT user_id FROM applications WHERE id = ?";

    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $applicationId);
    $statement->execute();

    $result = $statement->get_result();
    $row = $result->fetch_assoc();

    if ($row == null) {
        return 0;
    }

    return $row["user_id"];
}
