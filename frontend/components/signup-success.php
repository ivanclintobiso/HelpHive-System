<?php
$welcomeName = "";

if (isset($_SESSION["user_name"])) {
    $welcomeName = htmlspecialchars($_SESSION["user_name"]);
}
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>/frontend/assets/css/signup-success.css?v=<?php echo time(); ?>">

<div class="signup-success-overlay open" id="signup-success-overlay">

    <div class="signup-success-card">

        <div class="signup-success-logo">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/logo-home-page.png" alt="HelpHive logo">
        </div>

        <hr class="signup-success-line">

        <span class="signup-success-icon"><i class="fa-solid fa-check"></i></span>

        <h2 class="signup-success-title" id="signup-success-title">Sign Up Successful!</h2>

        <p class="signup-success-text" id="signup-success-text">
            Welcome to HelpHive, <?php echo $welcomeName; ?>! Your account was created.
        </p>

        <p class="signup-success-count" id="signup-success-count">
            Logging you in <span id="signup-success-number">3</span>...
        </p>

    </div>

</div>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/signup-success.js?v=<?php echo time(); ?>"></script>
