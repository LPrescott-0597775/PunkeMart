<?php
// Central setup: filesystem paths for includes; URL paths for browser assets.
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
// Automatically follows the folder name in htdocs. Adjust if using a custom web server mapping.
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/');
define('MODEL_PATH', BASE_PATH . '/app/models/');
define('CONTROLLER_PATH', BASE_PATH . '/app/controllers/');
define('VIEW_PATH', BASE_PATH . '/app/views/');
define('PARTIAL_PATH', VIEW_PATH . 'partials/');
define('CONFIG_PATH', BASE_PATH . '/config/');
define('INCLUDE_PATH', BASE_PATH . '/includes/');
define('IMAGE_URL', BASE_URL . 'assets/images/');
define('STYLE_URL', BASE_URL . 'assets/css/');
define('SCRIPT_URL', BASE_URL . 'assets/scripts/');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/logs/app_errors.log');
require_once INCLUDE_PATH . 'helper.php';
require_once CONFIG_PATH . 'Database.php';
session_start();
// Connect only for routes that need MySQL.
function connectDatabase(): PDO {
    return (new Database(require CONFIG_PATH . 'DBConfig.php'))->getConnection();
}
