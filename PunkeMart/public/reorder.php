<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/inventory_db.php';
require_once __DIR__ . '/reorder_controller.php';

$inventoryDB = new InventoryDB($conn);
$reorderController = new ReorderController($inventoryDB);

$items = $reorderController->handleRequest();

require_once __DIR__ . '/reorder_view.php';
