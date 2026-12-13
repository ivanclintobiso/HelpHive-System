<?php
include_once __DIR__ . "/../../../backend/settings/error-handler.php";
$pageTitle = "Admins";
$pageSubtitle = "See the people who can manage HelpHive. You can add a new admin or edit an existing one.";
$pageCss = "admin";

include __DIR__ . "/../../../backend/access-control/admin-required.php";

$users = getAllUsers($connection);

$admins = [];

foreach ($users as $user) {
    if ($user["role"] == "admin") {
        $admins[] = $user;
    }
}

// After a failed save, the matching pop-up reopens with its errors and typed values.
$formErrors = [];
$formValues = [];
$openModal = "";

if (isset($_SESSION["admin_form_errors"])) {
    $formErrors = $_SESSION["admin_form_errors"];
    unset($_SESSION["admin_form_errors"]);
}

if (isset($_SESSION["admin_form_old"])) {
    $formValues = $_SESSION["admin_form_old"];
    unset($_SESSION["admin_form_old"]);
}

if (isset($_SESSION["admin_form_target"])) {
    $openModal = $_SESSION["admin_form_target"];
    unset($_SESSION["admin_form_target"]);
}

function renderAdminModal($modalId, $title, $buttonText, $adminId, $defaults, $openModal, $formValues, $formErrors) {
    $isOpen = ($openModal == $modalId);
    $values = $isOpen ? $formValues : $defaults;
    $errors = $isOpen ? $formErrors : [];
    $isNew = ($adminId == 0);

    $passwordLabel = $isNew ? "Password" : "New Password (optional)";
    $passwordPlaceholder = $isNew ? "Create a password for the new admin" : "Leave blank to keep the current password";
    $imagePrefix = BASE_URL . "/frontend/assets/icons/";
    ?>
    <div class="admin-modal-overlay<?php echo $isOpen ? " open" : ""; ?>" id="<?php echo $modalId; ?>" role="dialog" aria-modal="true" aria-labelledby="<?php echo $modalId; ?>-title">
        <div class="admin-modal-card">

            <div class="admin-modal-head">
                <h2 class="admin-modal-title" id="<?php echo $modalId; ?>-title"><?php echo $title; ?></h2>
                <button type="button" class="admin-modal-close" data-close-modal aria-label="Close">&times;</button>
            </div>

            <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/admin-admin-action.php" class="admin-form" novalidate>
                <?php echo csrfField(); ?>

                <input type="hidden" name="admin_id" value="<?php echo $adminId; ?>">
                <input type="hidden" name="return_url" value="admins.php">

                <div class="admin-form-field">
                    <label for="<?php echo $modalId; ?>-first-name" class="admin-form-label">First Name</label>
                    <input type="text"
                           id="<?php echo $modalId; ?>-first-name"
                           name="first_name"
                           class="admin-form-input <?php if (isset($errors["first_name"])) { echo "input-error"; } ?>"
                           value="<?php echo safe($values["first_name"]); ?>">
                    <p class="admin-form-error"><?php if (isset($errors["first_name"])) { echo safe($errors["first_name"]); } ?></p>
                </div>

                <div class="admin-form-field">
                    <label for="<?php echo $modalId; ?>-last-name" class="admin-form-label">Last Name</label>
                    <input type="text"
                           id="<?php echo $modalId; ?>-last-name"
                           name="last_name"
                           class="admin-form-input <?php if (isset($errors["last_name"])) { echo "input-error"; } ?>"
                           value="<?php echo safe($values["last_name"]); ?>">
                    <p class="admin-form-error"><?php if (isset($errors["last_name"])) { echo safe($errors["last_name"]); } ?></p>
                </div>

                <div class="admin-form-field">
                    <label for="<?php echo $modalId; ?>-email" class="admin-form-label">Email Address</label>
                    <input type="email"
                           id="<?php echo $modalId; ?>-email"
                           name="email"
                           class="admin-form-input <?php if (isset($errors["email"])) { echo "input-error"; } ?>"
                           value="<?php echo safe($values["email"]); ?>">
                    <p class="admin-form-error"><?php if (isset($errors["email"])) { echo safe($errors["email"]); } ?></p>
                </div>

                <div class="admin-form-field">
                    <label for="<?php echo $modalId; ?>-password" class="admin-form-label"><?php echo $passwordLabel; ?></label>
                    <div class="admin-password-box">
                        <input type="password"
                               id="<?php echo $modalId; ?>-password"
                               name="password"
                               placeholder="<?php echo safe($passwordPlaceholder); ?>"
                               class="admin-form-input <?php if (isset($errors["password"])) { echo "input-error"; } ?>">
                        <button type="button" class="admin-eye" data-target="<?php echo $modalId; ?>-password"
                                data-eye="<?php echo $imagePrefix; ?>eye.svg"
                                data-eye-closed="<?php echo $imagePrefix; ?>eye-closed.svg">
                            <img src="<?php echo $imagePrefix; ?>eye-closed.svg" alt="" class="admin-eye-icon">
                        </button>
                    </div>
                    <p class="admin-form-error"><?php if (isset($errors["password"])) { echo safe($errors["password"]); } ?></p>
                </div>

                <div class="admin-form-buttons">
                    <button type="button" class="action-button neutral" data-close-modal>Cancel</button>
                    <button type="submit" class="action-button approve"><?php echo $buttonText; ?></button>
                </div>
            </form>

        </div>
    </div>
    <?php
}

include __DIR__ . "/../../components/admin-top.php";
?>

<section class="admin-panel">

    <div class="admin-form-top">
        <p class="panel-heading">All admins (<?php echo count($admins); ?>)</p>

        <button type="button" class="action-button approve" data-open-modal="admin-modal-add">Add Admin</button>
    </div>

    <div class="table-wrap">
        <table class="admin-table">

            <thead>
                <tr>
                    <th>Admin</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th class="actions-head">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($admins) == 0) { ?>
                    <tr>
                        <td colspan="4" class="table-empty">No admins found.</td>
                    </tr>
                <?php } ?>

                <?php foreach ($admins as $admin) { ?>

                    <tr>

                        <td>
                            <div class="person-cell">
                                <img src="<?php echo getProfileImageUrl($admin["profile_image"]); ?>"
                                     alt="Profile picture"
                                     class="person-avatar">

                                <div>
                                    <p class="cell-title"><?php echo safe($admin["first_name"] . " " . $admin["last_name"]); ?></p>
                                    <p class="cell-note"><?php echo safe($admin["email"]); ?></p>
                                </div>
                            </div>
                        </td>

                        <td>Admin</td>

                        <td><?php echo formatAdminDate($admin["created_at"]); ?></td>

                        <td>
                            <div class="actions-cell">
                                <button type="button" class="action-button neutral"
                                        data-open-modal="admin-modal-edit-<?php echo $admin["id"]; ?>">Edit</button>
                            </div>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>
    </div>

</section>

<?php
renderAdminModal("admin-modal-add", "Add Admin", "Create Admin", 0,
    ["first_name" => "", "last_name" => "", "email" => ""],
    $openModal, $formValues, $formErrors);

foreach ($admins as $admin) {
    renderAdminModal("admin-modal-edit-" . $admin["id"], "Edit Admin", "Save Changes", $admin["id"],
        ["first_name" => $admin["first_name"], "last_name" => $admin["last_name"], "email" => $admin["email"]],
        $openModal, $formValues, $formErrors);
}
?>

<?php include __DIR__ . "/../../components/admin-bottom.php"; ?>
