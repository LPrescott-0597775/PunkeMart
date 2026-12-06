<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($page['title']); ?></title>

    <link rel="stylesheet" href="<?= STYLE_URL ?>styles.css">
    <link rel="stylesheet" href="<?= STYLE_URL ?>shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="<?= SCRIPT_URL ?>navigation.js" defer></script>
    <script src="<?= SCRIPT_URL ?>cart.js?v=<?= filemtime(PUBLIC_PATH . '/assets/scripts/cart.js') ?>" defer></script>
    <script src="<?= SCRIPT_URL ?>global.js" defer></script>
</head>

<body>
    <div id="wrapper">
    <?php require PARTIAL_PATH . 'header.php'; ?>
    <main>
    <h1><?= esc($page['heading']); ?></h1>

    <p id="empty-cart">
        Add items to your cart
    </p>

    <div id="cart-items"></div>

    <div class="cart-actions">

        <a href="<?= BASE_URL ?>index.php?page=shop" class="secondary-button">
            Continue Shopping
        </a>

        <button id="checkout-button" type="button">
            Checkout
        </button>

    </div>
</main>
   
    <?php require PARTIAL_PATH . 'footer.php'; ?>
   
</div>
</body>
</html>
