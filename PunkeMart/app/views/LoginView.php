<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($page['title']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= STYLE_URL ?>styles.css" />
    <link rel="stylesheet" href="<?= STYLE_URL ?>images.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="<?= SCRIPT_URL ?>global.js" defer></script>
    <script src="<?= SCRIPT_URL ?>navigation.js" defer></script>
</head>

<body>
<div id="wrapper">
<?php require PARTIAL_PATH . 'header.php'; ?>


<main>
    <?php // TODO (authentication partner): replace temporary navigation buttons with login form. ?>

    <div class="textContainer">

        <p>Login not available, click below to redirect to either the admin pages, or public pages:</p>

        <div class="redirect-buttons">
            <a href="<?= BASE_URL ?>index.php?page=admin" class="action-button">Admin</a>
            <a href="<?= BASE_URL ?>index.php?page=home" class="action-button">Public</a>
        </div>

    </div>

</main>

<?php require PARTIAL_PATH . 'footer.php'; ?>

</div>
</body>

</html>