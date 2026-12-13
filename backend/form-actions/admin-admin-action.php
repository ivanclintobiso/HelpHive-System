<?php
include_once __DIR__ . "/../../backend/settings/error-handler.php";
include __DIR__ . "/../access-control/admin-required.php";
stopIfCsrfInvalid();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . BASE_URL . "/frontend/pages/admin/admins.php");
    exit;
}

$adminId = (int) getPostText("admin_id");
$firstName = getPostText("first_name");
$lastName = getPostText("last_name");
$email = strtolower(getPostText("email"));

$password = "";

if (isset($_POST["password"]) && !is_array($_POST["password"])) {
    $password = $_POST["password"];
}

$isNewAdmin = true;

if ($adminId > 0) {
    $isNewAdmin = false;
}

$formPage = BASE_URL . "/frontend/pages/admin/admins.php";

if (!$isNewAdmin) {
    $users = getAllUsers($connection);
    $adminToEdit = findRowById($users, $adminId);

    if ($adminToEdit == null || $adminToEdit["role"] != "admin") {
        finishAdminAction("That admin was not found.", true);
    }

}

$errors = [];

if ($firstName == "") {
    $errors["first_name"] = "Please enter the first name.";
}

if ($lastName == "") {
    $errors["last_name"] = "Please enter the last name.";
}

if ($email == "") {
    $errors["email"] = "Please enter the email.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
} else if (isEmailUsedByAnotherUser($connection, $email, $adminId)) {
    $errors["email"] = "This email is already used by another account.";
}

if ($isNewAdmin && $password == "") {
    $errors["password"] = "Please enter a password.";
} else if ($password != "" && strlen($password) < 8) {
    $errors["password"] = "The password must be at least 8 characters.";
}

if (count($errors) > 0) {
    $_SESSION["admin_form_errors"] = $errors;
    $_SESSION["admin_form_old"] = [
        "first_name" => $firstName,
        "last_name" => $lastName,
        "email" => $email
    ];
    $_SESSION["admin_form_target"] = $isNewAdmin ? "admin-modal-add" : "admin-modal-edit-" . $adminId;

    header("Location: " . $formPage);
    exit;
}

if ($isNewAdmin) {
    $isSaved = createAdminUser($connection, $firstName, $lastName, $email, $password);

    if (!$isSaved) {
        finishAdminAction("We could not create the admin. Please try again.", true);
    }

    $_SESSION["admin_message"] = $firstName . " " . $lastName . " is now an admin.";
    header("Location: " . BASE_URL . "/frontend/pages/admin/admins.php");
    exit;
}

$isSaved = updateAdminUser($connection, $adminId, $firstName, $lastName, $email, $password);

if (!$isSaved) {
    finishAdminAction("We could not save the changes. Please try again.", true);
}

$_SESSION["admin_message"] = "The admin details were saved.";
header("Location: " . BASE_URL . "/frontend/pages/admin/admins.php");
exit;
