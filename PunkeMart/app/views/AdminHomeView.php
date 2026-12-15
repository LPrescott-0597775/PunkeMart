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

    <div class="textContainer">

        <p>Welcome in, Admin.</p>

        <div class="redirect-buttons">
            <a href="<?= BASE_URL ?>index.php?page=orders" class="action-button">View Orders</a>
            <a href="<?= BASE_URL ?>index.php?page=customers" class="action-button">View Customers</a>
            <a href="<?= BASE_URL ?>index.php?page=inventory" class="action-button">View Inventory</a>
            <a href="<?= BASE_URL ?>index.php?page=reorder" class="action-button">Re-Order Inventory</a>

            <form method="post" action="<?= BASE_URL ?>index.php?page=logout">
                <input type="hidden" name="logout_token" value="<?= esc($_SESSION['logout_token'] ?? ''); ?>">
                <button type="submit" class="action-button">Log Out</button>
            </form>
        </div>

    </div>

</main>

<?php require PARTIAL_PATH . 'footer.php'; ?>

</div>
</body>

</html>