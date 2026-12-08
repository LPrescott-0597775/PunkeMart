<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/inventory_db.php';
require_once __DIR__ . '/customers_db.php';
require_once __DIR__ . '/orders_db.php';
require_once __DIR__ . '/checkout_controller.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$inventoryDB = new InventoryDB($conn);
$customersDB = new CustomersDB($conn);
$ordersDB = new OrdersDB($conn);

$checkoutController = new CheckoutController(
    $inventoryDB,
    $customersDB,
    $ordersDB,
    $conn
);

$page = $checkoutController->handleRequest();

require_once __DIR__ . '/checkout_view.php';