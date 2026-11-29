<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/orders_db.php';
require_once __DIR__ . '/orders_controller.php';

$ordersDB = new OrdersDB($conn);
$ordersController = new OrdersController($ordersDB);

$orders = $ordersController->handleRequest();

require_once __DIR__ . '/orders_view.php';
?>
