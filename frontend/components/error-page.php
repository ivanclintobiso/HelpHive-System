<?php
$baseUrl = "";

if (defined("BASE_URL")) {
    $baseUrl = BASE_URL;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo htmlspecialchars($errorInfo["title"]); ?> | HelpHive</title>

    <link rel="icon" type="image/png" href="<?php echo $baseUrl; ?>/frontend/assets/images/logo-branding-panel.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/frontend/assets/css/pages/error.css">
</head>
<body>

<main class="error-page">

    <section class="error-card">

        <span class="error-icon"><i class="<?php echo $errorInfo["icon"]; ?>"></i></span>

        <p class="error-code"><?php echo htmlspecialchars($errorInfo["code"]); ?></p>

        <h1 class="error-title"><?php echo htmlspecialchars($errorInfo["title"]); ?></h1>

        <p class="error-message"><?php echo htmlspecialchars($errorInfo["message"]); ?></p>

        <?php if ($errorInfo["details"] != "") { ?>
            <p class="error-details"><?php echo htmlspecialchars($errorInfo["details"]); ?></p>
        <?php } ?>

        <div class="error-buttons">
            <a href="<?php echo $baseUrl; ?>/frontend/pages/home.php" class="error-button error-button-green">Back to Home</a>
            <a href="javascript:history.back()" class="error-button error-button-outline">Go Back</a>
        </div>

        <?php if ($errorInfo["reference"] != "") { ?>
            <p class="error-reference">Error reference: <?php echo htmlspecialchars($errorInfo["reference"]); ?></p>
        <?php } ?>

    </section>

</main>

</body>
</html>
