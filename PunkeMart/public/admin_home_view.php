<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= esc($page['title']); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/images.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="assets/scripts/global.js" defer></script>
    <script src="assets/scripts/navigation.js" defer></script>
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
            <a href="orders.php">View Orders</a>
            <a href="customers.php">View Customers</a>
            <a href="inventory.php">View Inventory</a>
            <a href="reorder.php">Re-Order Inventory</a>
            <a href="index.php">Return to Public Site</a>
        </div>
    </nav>

    <a href="admin_home.php" class="logo">
        <img src="assets/images/punkemart.svg"
             alt="PunkéMart">
    </a>

</header>


<main>

    <div class="textContainer">

        <p>Welcome in, Admin.</p>

        <div class="redirect-buttons">
            <a href="orders.php" class="action-button">View Orders</a>
            <a href="customers.php" class="action-button">View Customers</a>
            <a href="inventory.php" class="action-button">View Inventory</a>
            <a href="reorder.php" class="action-button">Re-Order Inventory</a>
        </div>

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