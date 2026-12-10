<?php
$authErrors = [];
$authOld = [];
$openCard = "";

if (isset($_SESSION["auth_errors"])) {
    $authErrors = $_SESSION["auth_errors"];
    unset($_SESSION["auth_errors"]);
}

if (isset($_SESSION["auth_old"])) {
    $authOld = $_SESSION["auth_old"];
    unset($_SESSION["auth_old"]);
}

if (isset($_SESSION["auth_mode"])) {
    $openCard = $_SESSION["auth_mode"];
    unset($_SESSION["auth_mode"]);
}

if ($openCard == "" && isset($_GET["auth"])) {
    if ($_GET["auth"] == "login" || $_GET["auth"] == "signup" || $_GET["auth"] == "forgot") {
        $openCard = $_GET["auth"];
    }
}

$loginErrors = [];
$signupErrors = [];

if ($openCard == "login") {
    $loginErrors = $authErrors;
}

if ($openCard == "signup") {
    $signupErrors = $authErrors;
}

$resetStep = "email";
$resetEmail = "";
$resetErrors = [];
$resetMessage = "";
$resetShowCode = "";
$resetDoneTest = false;

if (isset($_SESSION["reset_step"])) {
    $resetStep = $_SESSION["reset_step"];
}

if (isset($_SESSION["reset_email"])) {
    $resetEmail = htmlspecialchars($_SESSION["reset_email"]);
}

if (isset($_SESSION["reset_show_code"])) {
    $resetShowCode = $_SESSION["reset_show_code"];
}

if ($openCard == "forgot") {
    if (isset($_SESSION["reset_errors"])) {
        $resetErrors = $_SESSION["reset_errors"];
        unset($_SESSION["reset_errors"]);
    }

    if (isset($_SESSION["reset_message"])) {
        $resetMessage = $_SESSION["reset_message"];
        unset($_SESSION["reset_message"]);
    }
}

if ($resetStep == "done") {
    if (isset($_SESSION["reset_done_test"])) {
        $resetDoneTest = $_SESSION["reset_done_test"];
    }

    if ($openCard == "forgot") {
        unset($_SESSION["reset_step"]);
        unset($_SESSION["reset_done_test"]);
    }
}

$maskedResetEmail = "";
if (isset($_SESSION["reset_email"])) {
    $maskedResetEmail = htmlspecialchars(substr($_SESSION["reset_email"], 0, 2) . "***@" . substr(strstr($_SESSION["reset_email"], "@"), 1));
}

$oldFirstName = "";
if (isset($authOld["first_name"])) {
    $oldFirstName = htmlspecialchars($authOld["first_name"]);
}

$oldLastName = "";
if (isset($authOld["last_name"])) {
    $oldLastName = htmlspecialchars($authOld["last_name"]);
}

$oldEmail = "";
if (isset($authOld["email"])) {
    $oldEmail = htmlspecialchars($authOld["email"]);
}

$oldLocation = "";
if (isset($authOld["location"])) {
    $oldLocation = htmlspecialchars($authOld["location"]);
}

$returnQuery = $_GET;
unset($returnQuery["auth"]);

$returnUrl = $_SERVER["PHP_SELF"];
if (count($returnQuery) > 0) {
    $returnUrl = $returnUrl . "?" . http_build_query($returnQuery);
}

if (isset($afterLoginPath)) {
    $returnUrl = BASE_URL . $afterLoginPath;
}
?>

<div class="auth-overlay <?php if ($openCard != "") { echo "open"; } ?>" id="auth-overlay">

    <div class="auth-card <?php if ($openCard == "login") { echo "show"; } ?>" id="login-card">

        <button type="button" class="auth-close">&times;</button>

        <div class="auth-logo">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/logo-home-page.png" alt="HelpHive logo">
        </div>

        <hr class="auth-line">

        <h2 class="auth-title">Login in or create your account</h2>
        <p class="auth-subtitle">
            Don't have an account?
            <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/signup.php" class="auth-switch open-signup">Sign Up</a>
        </p>

        <a href="<?php echo BASE_URL; ?>/backend/form-actions/google-login-action.php?return_url=<?php echo urlencode($returnUrl); ?>" class="social-button">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/google-logo.png" alt="Google logo">
            <span>Continue with Google</span>
        </a>


        <hr class="auth-line">

        <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/login-action.php" class="auth-form" novalidate>
            <?php echo csrfField(); ?>

            <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($returnUrl); ?>">

            <div class="auth-field">
                <label for="login-email" class="auth-label">Email Address</label>
                <input type="email"
                       id="login-email"
                       name="email"
                       class="auth-input <?php if (isset($loginErrors["email"])) { echo "input-error"; } ?>"
                       placeholder="Enter your email"
                       value="<?php echo $oldEmail; ?>">
                <p class="field-error"><?php if (isset($loginErrors["email"])) { echo htmlspecialchars($loginErrors["email"]); } ?></p>
            </div>

            <div class="auth-field">
                <label for="login-password" class="auth-label">Password</label>
                <div class="auth-password-box">
                    <input type="password"
                           id="login-password"
                           name="password"
                           class="auth-input <?php if (isset($loginErrors["password"])) { echo "input-error"; } ?>"
                           placeholder="Enter your password">
                    <button type="button" class="auth-eye" data-target="login-password"
                            data-eye="<?php echo BASE_URL; ?>/frontend/assets/icons/eye.svg"
                            data-eye-closed="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg" alt="" class="auth-eye-icon">
                    </button>
                </div>
                <p class="field-error"><?php if (isset($loginErrors["password"])) { echo htmlspecialchars($loginErrors["password"]); } ?></p>
            </div>

            <a href="<?php echo BASE_URL; ?>/backend/form-actions/forgot-password-action.php?restart=1&return_url=<?php echo urlencode($returnUrl); ?>" class="forgot-link open-forgot">Forgot Password?</a>

            <button type="submit" class="auth-submit">Log In</button>

        </form>

        <p class="auth-terms">
            By creating an account, you agree to our
            <a href="<?php echo BASE_URL; ?>/frontend/pages/terms.php" target="_blank">Terms of Use</a>
            and
            <a href="<?php echo BASE_URL; ?>/frontend/pages/privacy.php" target="_blank">Privacy Policy</a>.
        </p>

    </div>


    <div class="auth-card <?php if ($openCard == "signup") { echo "show"; } ?>" id="signup-card">

        <button type="button" class="auth-close">&times;</button>

        <div class="auth-logo">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/logo-home-page.png" alt="HelpHive logo">
        </div>

        <hr class="auth-line">

        <h2 class="auth-title">Sign Up</h2>
        <p class="auth-subtitle">
            Already have an account?
            <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/login.php" class="auth-switch open-login">Log In</a>
        </p>

        <a href="<?php echo BASE_URL; ?>/backend/form-actions/google-login-action.php?return_url=<?php echo urlencode($returnUrl); ?>" class="social-button">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/google-logo.png" alt="Google logo">
            <span>Continue with Google</span>
        </a>


        <hr class="auth-line">

        <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/signup-action.php" class="auth-form" novalidate>
            <?php echo csrfField(); ?>

            <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($returnUrl); ?>">

            <div class="auth-row">
                <div class="auth-field">
                    <label for="signup-first-name" class="auth-label">First Name</label>
                    <input type="text"
                           id="signup-first-name"
                           name="first_name"
                           class="auth-input <?php if (isset($signupErrors["first_name"])) { echo "input-error"; } ?>"
                           placeholder="Enter your first name"
                           value="<?php echo $oldFirstName; ?>">
                    <p class="field-error"><?php if (isset($signupErrors["first_name"])) { echo htmlspecialchars($signupErrors["first_name"]); } ?></p>
                </div>

                <div class="auth-field">
                    <label for="signup-last-name" class="auth-label">Last Name</label>
                    <input type="text"
                           id="signup-last-name"
                           name="last_name"
                           class="auth-input <?php if (isset($signupErrors["last_name"])) { echo "input-error"; } ?>"
                           placeholder="Enter your last name"
                           value="<?php echo $oldLastName; ?>">
                    <p class="field-error"><?php if (isset($signupErrors["last_name"])) { echo htmlspecialchars($signupErrors["last_name"]); } ?></p>
                </div>
            </div>

            <div class="auth-field">
                <label for="signup-email" class="auth-label">Email Address</label>
                <input type="email"
                       id="signup-email"
                       name="email"
                       class="auth-input <?php if (isset($signupErrors["email"])) { echo "input-error"; } ?>"
                       placeholder="Enter your email"
                       value="<?php echo $oldEmail; ?>">
                <p class="field-error"><?php if (isset($signupErrors["email"])) { echo htmlspecialchars($signupErrors["email"]); } ?></p>
            </div>

            <div class="auth-field">
                <label for="signup-password" class="auth-label">Password</label>
                <div class="auth-password-box">
                    <input type="password"
                           id="signup-password"
                           name="password"
                           class="auth-input <?php if (isset($signupErrors["password"])) { echo "input-error"; } ?>"
                           placeholder="Enter your password">
                    <button type="button" class="auth-eye" data-target="signup-password"
                            data-eye="<?php echo BASE_URL; ?>/frontend/assets/icons/eye.svg"
                            data-eye-closed="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg">
                        <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg" alt="" class="auth-eye-icon">
                    </button>
                </div>
                <p class="field-error"><?php if (isset($signupErrors["password"])) { echo htmlspecialchars($signupErrors["password"]); } ?></p>
            </div>

            <div class="auth-field">
                <label for="signup-location" class="auth-label">Location</label>
                <input type="text"
                       id="signup-location"
                       name="location"
                       class="auth-input"
                       placeholder="Enter your city and province"
                       value="<?php echo $oldLocation; ?>">
            </div>

            <button type="submit" class="auth-submit">Sign Up</button>

        </form>

        <p class="auth-terms">
            By creating an account, you agree to our
            <a href="<?php echo BASE_URL; ?>/frontend/pages/terms.php" target="_blank">Terms of Use</a>
            and
            <a href="<?php echo BASE_URL; ?>/frontend/pages/privacy.php" target="_blank">Privacy Policy</a>.
        </p>

    </div>

    <div class="auth-card <?php if ($openCard == "forgot") { echo "show"; } ?>" id="forgot-card">

        <button type="button" class="auth-close">&times;</button>

        <div class="auth-logo">
            <img src="<?php echo BASE_URL; ?>/frontend/assets/images/logo-home-page.png" alt="HelpHive logo">
        </div>

        <hr class="auth-line">


        <?php if ($resetStep == "done") { ?>

            <div class="forgot-success">

                <span class="forgot-icon forgot-icon-green"><i class="fa-solid fa-check"></i></span>

                <h2 class="auth-title">Password changed!</h2>
                <p class="forgot-text">Your password was saved. You can now log in with your new password.</p>

                <?php if ($resetDoneTest) { ?>
                    <p class="forgot-note">Test accounts keep their original password. Use the password you always use for this test account.</p>
                <?php } ?>

                <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/login.php" class="forgot-submit open-login">Go to Log In</a>

            </div>

        <?php } else if ($resetStep == "password") { ?>

            <span class="forgot-icon"><i class="fa-solid fa-lock"></i></span>

            <h2 class="auth-title">Create a new password</h2>
            <p class="forgot-text">Your code was correct. Choose a new password for your account.</p>

            <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/forgot-password-action.php" class="auth-form" novalidate>
                <?php echo csrfField(); ?>

                <input type="hidden" name="step" value="password">
                <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($returnUrl); ?>">

                <div class="auth-field">
                    <label for="reset-new-password" class="auth-label">New Password *</label>
                    <div class="auth-password-box">
                        <input type="password"
                               id="reset-new-password"
                               name="new_password"
                               class="auth-input <?php if (isset($resetErrors["new_password"])) { echo "input-error"; } ?>">
                        <button type="button" class="auth-eye" data-target="reset-new-password"
                                data-eye="<?php echo BASE_URL; ?>/frontend/assets/icons/eye.svg"
                                data-eye-closed="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg" alt="" class="auth-eye-icon">
                        </button>
                    </div>
                    <p class="field-error"><?php if (isset($resetErrors["new_password"])) { echo htmlspecialchars($resetErrors["new_password"]); } ?></p>
                </div>

                <div class="auth-field">
                    <label for="reset-confirm-password" class="auth-label">Confirm New Password *</label>
                    <div class="auth-password-box">
                        <input type="password"
                               id="reset-confirm-password"
                               name="confirm_password"
                               class="auth-input <?php if (isset($resetErrors["confirm_password"])) { echo "input-error"; } ?>">
                        <button type="button" class="auth-eye" data-target="reset-confirm-password"
                                data-eye="<?php echo BASE_URL; ?>/frontend/assets/icons/eye.svg"
                                data-eye-closed="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg">
                            <img src="<?php echo BASE_URL; ?>/frontend/assets/icons/eye-closed.svg" alt="" class="auth-eye-icon">
                        </button>
                    </div>
                    <p class="field-error"><?php if (isset($resetErrors["confirm_password"])) { echo htmlspecialchars($resetErrors["confirm_password"]); } ?></p>
                </div>

                <p class="field-error forgot-general"><?php if (isset($resetErrors["general"])) { echo htmlspecialchars($resetErrors["general"]); } ?></p>

                <button type="submit" class="forgot-submit">Save New Password</button>

            </form>

        <?php } else if ($resetStep == "code") { ?>

            <span class="forgot-icon"><i class="fa-regular fa-envelope"></i></span>

            <h2 class="auth-title">Check your email</h2>
            <p class="forgot-text">
                We sent a 6-digit code to
                <strong><?php echo $maskedResetEmail; ?></strong>.
                The code expires in <?php echo RESET_CODE_MINUTES; ?> minutes,
                and you have <?php echo RESET_MAX_ATTEMPTS; ?> attempts to enter it correctly.
            </p>

            <?php if ($resetShowCode != "") { ?>
                <p class="forgot-note">Test mode: no real email is sent. Your code is <strong><?php echo $resetShowCode; ?></strong></p>
            <?php } ?>

            <?php if ($resetMessage != "") { ?>
                <p class="forgot-note"><?php echo htmlspecialchars($resetMessage); ?></p>
            <?php } ?>

            <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/forgot-password-action.php" class="auth-form" novalidate>
                <?php echo csrfField(); ?>

                <input type="hidden" name="step" value="code">
                <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($returnUrl); ?>">

                <div class="auth-field">
                    <label for="reset-code" class="auth-label">Verification Code *</label>
                    <input type="text"
                           id="reset-code"
                           name="code"
                           maxlength="6"
                           inputmode="numeric"
                           autocomplete="one-time-code"
                           placeholder="000000"
                           class="auth-input code-input <?php if (isset($resetErrors["code"])) { echo "input-error"; } ?>">
                    <p class="field-error"><?php if (isset($resetErrors["code"])) { echo htmlspecialchars($resetErrors["code"]); } ?></p>
                </div>

                <button type="submit" class="forgot-submit">Verify Code</button>

            </form>

            <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/forgot-password-action.php" class="forgot-resend">
                <?php echo csrfField(); ?>
                <input type="hidden" name="step" value="resend">
                <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($returnUrl); ?>">
                <span>Didn't get the code?</span>
                <button type="submit" class="forgot-link-button">Resend code</button>
            </form>

            <p class="forgot-back">
                <a href="<?php echo BASE_URL; ?>/backend/form-actions/forgot-password-action.php?restart=1&return_url=<?php echo urlencode($returnUrl); ?>">Use a different email</a>
            </p>

        <?php } else { ?>

            <span class="forgot-icon"><i class="fa-solid fa-key"></i></span>

            <h2 class="auth-title">Forgot your password?</h2>
            <p class="forgot-text">Enter the email you used to register. We will send you a 6-digit code to reset your password.</p>

            <form method="post" action="<?php echo BASE_URL; ?>/backend/form-actions/forgot-password-action.php" class="auth-form" novalidate>
                <?php echo csrfField(); ?>

                <input type="hidden" name="step" value="email">
                <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($returnUrl); ?>">

                <div class="auth-field">
                    <label for="reset-email" class="auth-label">Registered Email Address *</label>
                    <input type="email"
                           id="reset-email"
                           name="email"
                           class="auth-input <?php if (isset($resetErrors["email"])) { echo "input-error"; } ?>"
                           placeholder="Enter your registered email"
                           value="<?php echo $resetEmail; ?>">
                    <p class="field-error"><?php if (isset($resetErrors["email"])) { echo htmlspecialchars($resetErrors["email"]); } ?></p>
                </div>

                <button type="submit" class="forgot-submit">Send Code</button>

            </form>

            <p class="forgot-back">
                Remembered it?
                <a href="<?php echo BASE_URL; ?>/frontend/pages/auth/login.php" class="open-login">Back to Log In</a>
            </p>

        <?php } ?>

    </div>

</div>

<script src="<?php echo BASE_URL; ?>/frontend/assets/js/auth-modal.js?v=<?php echo time(); ?>"></script>
<script src="<?php echo BASE_URL; ?>/frontend/assets/js/forgot-password.js?v=<?php echo time(); ?>"></script>
