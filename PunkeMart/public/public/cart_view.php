<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($page['title']); ?></title>

    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="assets/scripts/navigation.js" defer></script>
    <script src="assets/scripts/cart.js" defer></script>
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
        <a href="cart.php" aria-label="Shopping Cart">

            <i class="fa-solid fa-bag-shopping"></i>

        </a>
    </div>

</header>
    <main>
    <h1><?= esc($page['heading']); ?></h1>

    <p id="empty-cart">
        Add items to your cart
    </p>

    <div id="cart-items"></div>

    <div class="cart-actions">

        <a href="shop.php" class="secondary-button">
            Continue Shopping
        </a>

        <button id="checkout-button" type="button">
            Checkout
        </button>

    </div>
</main>
   
    <footer>
    Copyright &copy; 2026<br>
    This page was last updated on:
    <span class="lastModified"></span>
</footer>
   
</div>
</body>
</html>
