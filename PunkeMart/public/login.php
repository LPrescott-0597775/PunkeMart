<?php

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/login_controller.php';

$loginController = new LoginController();

$page = $loginController->handleRequest();

require_once __DIR__ . '/login_view.php';