<?php
session_start();

include __DIR__ . "/../../../backend/settings/app-settings.php";
include __DIR__ . "/../../../backend/settings/database-connection.php";
include __DIR__ . "/../../../backend/database-queries/user-queries.php";

$pageTitle = "My Profile";
$pageCss = "my-profile";

$homePage = BASE_URL . "/frontend/pages/home.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . $homePage);
    exit;
}

$userId = (int) $_SESSION["user_id"];
$user = getUserById($connection, $userId);

if ($user === null) {
    unset($_SESSION["user_id"]);
    header("Location: " . $homePage);
    exit;
}

$errors = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = trim((string) ($_POST["first_name"] ?? ""));
    $lastName = trim((string) ($_POST["last_name"] ?? ""));
    $email = trim((string) ($_POST["email"] ?? ""));
    $location = trim((string) ($_POST["location"] ?? ""));

    if ($firstName === "") {
        $errors[] = "Please enter your first name.";
    }

    if ($lastName === "") {
        $errors[] = "Please enter your last name.";
    }

    if ($email === "") {
        $errors[] = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        $existingUser = getUserByEmail($connection, $email);
        if ($existingUser !== null && (int) $existingUser["id"] !== $userId) {
            $errors[] = "This email is already associated with another account.";
        }
    }

    if (count($errors) === 0) {
        $updatedUser = [
            "first_name" => $firstName,
            "last_name" => $lastName,
            "email" => $email,
            "location" => $location
        ];

        if (updateUserProfile($connection, $userId, $updatedUser)) {
            $user["first_name"] = $firstName;
            $user["last_name"] = $lastName;
            $user["email"] = $email;
            $user["location"] = $location;
            $_SESSION["user_name"] = $firstName;
            $successMessage = "Your profile was updated successfully.";
        } else {
            $errors[] = "The profile could not be saved. Please try again.";
        }
    }
}

include __DIR__ . "/../../components/header.php";
?>

<main class="page-shell">
    <div class="profile-layout">
        <aside class="profile-summary">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user["first_name"] ?? "U", 0, 1) . substr($user["last_name"] ?? "S", 0, 1)); ?>
            </div>

            <h2><?php echo htmlspecialchars($user["first_name"] . " " . $user["last_name"]); ?></h2>
            <p class="profile-role">Volunteer</p>

            <div class="summary-meta">
                <div class="meta-item">
                    <i class="fa-solid fa-envelope"></i>
                    <span><?php echo htmlspecialchars($user["email"] ?? "No email on file"); ?></span>
                </div>

                <div class="meta-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <span><?php echo htmlspecialchars($user["location"] !== "" ? $user["location"] : "Location not set"); ?></span>
                </div>
            </div>
        </aside>

        <section class="profile-card">
            <div class="page-heading">
                <div>
                    <h1>My Profile</h1>
                    <p class="page-subtitle">Update your personal details and contact information.</p>
                </div>
                <span class="header-badge"><i class="fa-solid fa-circle-check"></i> Active account</span>
            </div>

            <?php if ($successMessage !== "") { ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
            <?php } ?>

            <?php if (count($errors) > 0) { ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error) { ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <form method="post" action="my-profile.php" novalidate>
                <div class="form-grid">
                    <div class="field">
                        <label for="first-name">First Name</label>
                        <input id="first-name" name="first_name" type="text" value="<?php echo htmlspecialchars($user["first_name"] ?? ""); ?>" required>
                    </div>

                    <div class="field">
                        <label for="last-name">Last Name</label>
                        <input id="last-name" name="last_name" type="text" value="<?php echo htmlspecialchars($user["last_name"] ?? ""); ?>" required>
                    </div>

                    <div class="field full-width">
                        <label for="email">Email Address</label>
                        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($user["email"] ?? ""); ?>" required>
                    </div>

                    <div class="field full-width">
                        <label for="location">Location</label>
                        <input id="location" name="location" type="text" value="<?php echo htmlspecialchars($user["location"] ?? ""); ?>" placeholder="Cebu, Philippines">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?php echo BASE_URL; ?>/frontend/pages/volunteer/account-settings.php" class="btn-secondary">Account Settings</a>
                    <button type="submit" class="btn-primary">Save Changes</button>
                </div>
            </form>
        </section>
    </div>
</main>

<?php include __DIR__ . "/../../components/footer.php"; ?>
