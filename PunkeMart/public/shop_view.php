<!DOCTYPE html>
<html lang="en">
<head>
	<title><?= esc($page['title']); ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script src="scripts/jquery-3.7.1.min.js"></script>
	<link rel="stylesheet" href="assets/css/styles.css" />
	<link rel="stylesheet" href="assets/css/images.css" />
	<link rel="stylesheet" href="assets/css/shop.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<script src="assets/scripts/navigation.js" defer></script>
	<script src="assets/scripts/cart.js" defer></script>
	<script src="assets/scripts/shop.js" defer></script>
	<script src="assets/scripts/global.js" defer></script>
</head>

<body>
<div id="wrapper">
<header>

    <nav>
        <button class="menuButton"
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false">

            <i class="fas fa-bars"></i>

        </button>

        <div class="nav-mobile">
    <a href="index.php">Home</a>
    <a href="shop.php">Shop</a>
    <a href="login.php">Admin</a>
</div>
    </nav>

    <a href="index.php" class="logo">
        <img src="assets/images/punkemart.svg"
             alt="PunkéMart">
    </a>

    <div class="cartButton">
        <a href="cart.html"
           aria-label="Shopping Cart">

            <i class="fa-solid fa-bag-shopping"></i>

        </a>
    </div>

</header>


<main>

    <!-- this will be replaced with a filter system later on -->
    <h2><?= esc($page['heading']); ?></h2>

    <section id="product-list" class="product-grid">

        <?php foreach ($page['items'] as $item): ?>

            <div class="product-card"
                data-product-id="<?= esc($item['itemID']); ?>"
                data-product-name="<?= esc($item['itemName']); ?>"
                data-product-price="<?= esc($item['price']); ?>">

                <img class="shopImg"
                    src="<?= esc($item['image']); ?>"
                    alt="<?= esc($item['itemName']); ?>">

                <p class="product-name">
                    <?= esc($item['itemName']); ?>
                </p>

                <p class="product-price">
                    $<?= number_format((float)$item['price'], 2); ?>
                </p>

                <?php if ($item['stockOnHand'] > 0): ?>

                    <label>
                        Quantity
                        <input class="number product-quantity"
                            type="number"
                            min="1"
                            max="<?= esc($item['stockOnHand']); ?>"
                            step="1"
                            value="1">
                    </label>

                    <button class="action-button primary-button add-to-cart"
                        type="button">
                        Add to Cart
                    </button>

                <?php else: ?>

                    <p>Out of Stock</p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </section>

</main>

<footer>
    Copyright &copy; 2026<br>
    This page was last updated on:
    <span class="lastModified"></span>
</footer>

</div>

</body>

</html>
