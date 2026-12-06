<!DOCTYPE html>
<html lang="en">
<head>
	<title><?= esc($page['title']); ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="<?= STYLE_URL ?>styles.css" />
	<link rel="stylesheet" href="<?= STYLE_URL ?>images.css" />
	<link rel="stylesheet" href="<?= STYLE_URL ?>shop.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<script src="<?= SCRIPT_URL ?>navigation.js" defer></script>
    <!-- Reload JavaScript whenever the source file changes. -->
    <script src="<?= SCRIPT_URL ?>cart.js?v=<?= filemtime(PUBLIC_PATH . '/assets/scripts/cart.js') ?>" defer></script>

    <script src="<?= SCRIPT_URL ?>shop.js?v=<?= filemtime(PUBLIC_PATH . '/assets/scripts/shop.js') ?>" defer></script>
	<script src="<?= SCRIPT_URL ?>global.js" defer></script>
</head>

<body>
<div id="wrapper">
<?php require PARTIAL_PATH . 'header.php'; ?>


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
                    src="<?= esc(BASE_URL . ($item['image'] ?: 'assets/images/shop_PLACEHOLDER.png')); ?>"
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

<?php require PARTIAL_PATH . 'footer.php'; ?>

</div>

</body>

</html>
