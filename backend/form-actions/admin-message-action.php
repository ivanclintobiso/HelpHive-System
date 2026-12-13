<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include __DIR__ . "/../access-control/admin-required.php";
stopIfCsrfInvalid();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . BASE_URL . "/frontend/pages/admin/dashboard.php");
    exit;
}

$messageId = (int) getPostText("message_id");
$action = getPostText("action");

$messages = getMessagesForAdmin($connection);
$message = findRowById($messages, $messageId);

if ($message == null) {
    finishAdminAction("That message was not found.", true);
}

if ($action == "reply") {
    $replyText = getPostText("reply_text");

    if ($replyText == "") {
        finishAdminAction("Please write your reply first.", true);
    }

    // Replies go to the sender's email, the same address they gave on the Contact Us page.
    $replySubject = "HelpHive: Re: " . $message["subject"];
    $replyBody = "Hello " . $message["full_name"] . ",\n\n";
    $replyBody = $replyBody . $replyText . "\n\n";
    $replyBody = $replyBody . "HelpHive";

    $isSent = sendEmail($message["email"], $replySubject, $replyBody);

    if (!$isSent) {
        finishAdminAction("The reply could not be emailed. Check the mail settings and try again.", true);
    }

    if ($connection != null) {
        updateMessageRead($connection, $messageId, 1);
    }

    finishAdminAction("Reply emailed to " . $message["email"] . ".", false);
}

if ($action == "read") {
    updateMessageRead($connection, $messageId, 1);

    finishAdminAction("Message marked as read.", false);
}

if ($action == "unread") {
    updateMessageRead($connection, $messageId, 0);

    finishAdminAction("Message marked as unread.", false);
}

finishAdminAction("Unknown action.", true);