<?php
$isAdminPage = in_array($route, $adminRoutes, true);
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = $isLoggedIn && (($_SESSION['role'] ?? '') === 'admin');

if ($isLoggedIn) {
    $_SESSION['logout_token'] ??= bin2hex(random_bytes(32));
}
?>
<header>
    <?php if ($route !== 'login'): ?>
    <nav>
        <button class="menuButton" type="button" aria-label="Open navigation menu" aria-expanded="false"><i class="fas fa-bars"></i></button>
        <div class="nav-mobile">
            <?php if ($isAdminPage): ?>
                <a href="<?= BASE_URL ?>index.php?page=orders">View Orders</a>
                <a href="<?= BASE_URL ?>index.php?page=customers">View Customers</a>
                <a href="<?= BASE_URL ?>index.php?page=inventory">View Inventory</a>
                <a href="<?= BASE_URL ?>index.php?page=reorder">Re-Order Inventory</a>
                <a href="<?= BASE_URL ?>index.php?page=home">Return to Public Site</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>index.php?page=home">Home</a>
                <a href="<?= BASE_URL ?>index.php?page=shop">Shop</a>
                <a href="<?= BASE_URL ?>index.php?page=login">Admin</a>
            <?php endif; ?>
        </div>
    </nav>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>index.php?page=<?= $isAdminPage ? 'admin' : ($route === 'login' ? 'login' : 'home') ?>" class="logo"><img src="<?= IMAGE_URL ?>punkemart.svg" alt="PunkéMart"></a>
    <?php if (!$isAdminPage && $route !== 'login'): ?>
    <div class="cartButton"><a href="<?= BASE_URL ?>index.php?page=cart" aria-label="Shopping Cart"><i class="fa-solid fa-bag-shopping"></i></a></div>
    <?php endif; ?>
</header>
