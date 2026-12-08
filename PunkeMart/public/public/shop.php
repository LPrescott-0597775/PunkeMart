<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/inventory_db.php';
require_once __DIR__ . '/shop_controller.php';

$inventoryDB = new InventoryDB($conn);
$shopController = new ShopController($inventoryDB);

$page = $shopController->handleRequest();

require_once __DIR__ . '/shop_view.php';