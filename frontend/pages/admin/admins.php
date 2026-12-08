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

include __DIR__ . "/../../components/admin-top.php";
?>

<section class="admin-panel">

    <div class="admin-form-top">
        <p class="panel-heading">All admins (<?php echo count($admins); ?>)</p>

        <a href="<?php echo BASE_URL; ?>/frontend/pages/admin/edit-admin.php" class="action-button approve">Add Admin</a>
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
                                <a href="<?php echo BASE_URL; ?>/frontend/pages/admin/edit-admin.php?id=<?php echo $admin["id"]; ?>"
                                   class="action-button neutral">Edit</a>
                            </div>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>
    </div>

</section>

<?php include __DIR__ . "/../../components/admin-bottom.php"; ?>
