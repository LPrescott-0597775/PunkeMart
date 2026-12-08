<?php

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/cart_controller.php';

$cartController = new CartController();

$page = $cartController->handleRequest();

require_once __DIR__ . '/cart_view.php';