<?php

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/admin_home_controller.php';

$adminHomeController = new AdminHomeController();

$page = $adminHomeController->handleRequest();

require_once __DIR__ . '/admin_home_view.php';