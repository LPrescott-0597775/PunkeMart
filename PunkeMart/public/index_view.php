<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($page['title']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="scripts/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/images.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="assets/scripts/navigation.js" defer></script>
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
        <a href="cart.php"
           aria-label="Shopping Cart">

            <i class="fa-solid fa-bag-shopping"></i>

        </a>
    </div>

</header>


<main>

    <img src="assets/images/punkemart_home_promo.jpg"
         alt=""
         class="homeImage">

    <div class="textContainer">

        <p>At Punk&#233;Mart, we asked ourselves one very important question: “What if Pokémon had a punk phase?” Nobody stopped us, so here we are. We make gear for trainers who think catching ’em all sounds better with an electric guitar, some ripped jeans, their favorite combat boots, and an attitude.</p>

        <p>Whether you’re set on defining your own meta or just here for the spooky ghost types, we’ve got something for you. So grab your favorite Poké Ball, crank up the music, and embrace your inner rebel. Go catch ’em all, and look cool doing it!</p>

    </div>

    <div class="shopnow">
        <a class="shopnow" href="shop.php">Shop Now!</a>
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