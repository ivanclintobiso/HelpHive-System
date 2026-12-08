<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageCss = "admin";

include __DIR__ . "/../../../backend/access-control/admin-required.php";

$adminId = (int) getTextFromUrl("id");

$values = [
    "first_name" => "",
    "last_name" => "",
    "email" => ""
];

$pageTitle = "Add Admin";
$pageSubtitle = "Create a new admin account. The admin can log in with this email and password.";
$buttonText = "Create Admin";
$passwordLabel = "Password";

if ($adminId > 0) {
    $users = getAllUsers($connection);
    $adminToEdit = findRowById($users, $adminId);

    if ($adminToEdit == null || $adminToEdit["role"] != "admin") {
        $_SESSION["admin_error"] = "That admin was not found.";
        header("Location: " . BASE_URL . "/frontend/pages/admin/admins.php");
        exit;
    }

    $values["first_name"] = $adminToEdit["first_name"];
    $values["last_name"] = $adminToEdit["last_name"];
    $values["email"] = $adminToEdit["email"];

    $pageTitle = "Edit Admin";
    $pageSubtitle = "Change the name or email. Leave the password empty if you do not want to change it.";
    $buttonText = "Save Changes";
    $passwordLabel = "New Password (optional)";
}

$formErrors = [];

if (isset($_SESSION["admin_form_errors"])) {
    $formErrors = $_SESSION["admin_form_errors"];
    unset($_SESSION["admin_form_errors"]);
}

if (isset($_SESSION["admin_form_old"])) {
    $values = $_SESSION["admin_form_old"];
    unset($_SESSION["admin_form_old"]);
}

include __DIR__ . "/../../components/admin-top.php";
?>

<section class="admin-panel">

    <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/admin-admin-action.php" class="admin-form" novalidate>
        <?php echo csrfField(); ?>

        <input type="hidden" name="admin_id" value="<?php echo $adminId; ?>">
        <input type="hidden" name="return_url" value="admins.php">

        <div class="admin-form-field">
            <label for="first-name" class="admin-form-label">First Name</label>
            <input type="text"
                   id="first-name"
                   name="first_name"
                   class="admin-form-input <?php if (isset($formErrors["first_name"])) { echo "input-error"; } ?>"
                   value="<?php echo safe($values["first_name"]); ?>">
            <p class="admin-form-error"><?php if (isset($formErrors["first_name"])) { echo safe($formErrors["first_name"]); } ?></p>
        </div>

        <div class="admin-form-field">
            <label for="last-name" class="admin-form-label">Last Name</label>
            <input type="text"
                   id="last-name"
                   name="last_name"
                   class="admin-form-input <?php if (isset($formErrors["last_name"])) { echo "input-error"; } ?>"
                   value="<?php echo safe($values["last_name"]); ?>">
            <p class="admin-form-error"><?php if (isset($formErrors["last_name"])) { echo safe($formErrors["last_name"]); } ?></p>
        </div>

        <div class="admin-form-field">
            <label for="email" class="admin-form-label">Email Address</label>
            <input type="email"
                   id="email"
                   name="email"
                   class="admin-form-input <?php if (isset($formErrors["email"])) { echo "input-error"; } ?>"
                   value="<?php echo safe($values["email"]); ?>">
            <p class="admin-form-error"><?php if (isset($formErrors["email"])) { echo safe($formErrors["email"]); } ?></p>
        </div>

        <div class="admin-form-field">
            <label for="password" class="admin-form-label"><?php echo $passwordLabel; ?></label>
            <input type="password"
                   id="password"
                   name="password"
                   class="admin-form-input <?php if (isset($formErrors["password"])) { echo "input-error"; } ?>">
            <p class="admin-form-error"><?php if (isset($formErrors["password"])) { echo safe($formErrors["password"]); } ?></p>
        </div>

        <div class="admin-form-buttons">
            <a href="<?php echo BASE_URL; ?>/frontend/pages/admin/admins.php" class="action-button neutral">Cancel</a>
            <button type="submit" class="action-button approve"><?php echo $buttonText; ?></button>
        </div>

    </form>

</section>

<?php include __DIR__ . "/../../components/admin-bottom.php"; ?>
