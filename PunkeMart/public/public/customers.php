<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/customers_db.php';
require_once __DIR__ . '/customers_controller.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$customersDB = new CustomersDB($conn);
$customersController = new CustomersController($customersDB);

$customers = $customersController->handleRequest();

require_once __DIR__ . '/customers_view.php';