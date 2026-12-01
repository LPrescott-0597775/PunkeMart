<?php

require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/index_controller.php';

$indexController = new IndexController();

$page = $indexController->handleRequest();

require_once __DIR__ . '/index_view.php';