
<?php

// Display PHP errors during local development.
// Disable these settings before deploying the website.
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Load shared configuration, paths, and session.
require_once __DIR__ . '/../config/bootstrap.php';

// Determine which page was requested.
// Default to the home page.
$route = $_GET['page'] ?? 'home';

// Reject invalid route parameter types.
if (!is_string($route)) {
    http_response_code(404);
    exit('Page not found.');
}


// ---------- ADMINISTRATIVE ROUTES ----------

// Used by header.php to display admin navigation.
$adminRoutes = [
    'admin',
    'orders',
    'customers',
    'inventory',
    'reorder'
];

// Protect administrator pages

$protectedAdminRoutes = ['admin', 'items', 'orders', 'customers', 'inventory', 'reorder'];

if (in_array($route, $protectedAdminRoutes, true)) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'index.php?page=login');
        exit;
    }

    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo 'Access denied.';
        exit;
    }
}


// ---------- DATABASE CONNECTION ----------

// Only connect to MySQL for pages that require it.
$databaseRoutes = [
    'shop',
    'checkout',
    'orders',
    'customers',
    'inventory',
    'reorder'
];

if (in_array($route, $databaseRoutes, true)) {

    try {

        $conn = connectDatabase();
        $pdo = $conn;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        http_response_code(500);

        exit('Unable to connect to the database.');
    }
}


// ---------- APPLICATION ROUTER ----------

switch ($route) {

    // ---------- HOME PAGE ----------

    case 'home':

        require_once CONTROLLER_PATH . 'HomeController.php';

        $controller = new HomeController();

        $page = $controller->handleRequest();

        require_once VIEW_PATH . 'HomeView.php';

        break;


    // ---------- SHOP PAGE ----------

    case 'shop':

        require_once MODEL_PATH . 'InventoryDB.php';
        require_once CONTROLLER_PATH . 'ShopController.php';

        $inventoryDB = new InventoryDB($conn);

        $shopController = new ShopController($inventoryDB);

        $page = $shopController->handleRequest();

        require_once VIEW_PATH . 'ShopView.php';

        break;


    // ---------- SHOPPING CART ----------

    case 'cart':

        require_once CONTROLLER_PATH . 'CartController.php';

        $cartController = new CartController();

        $page = $cartController->handleRequest();

        require_once VIEW_PATH . 'CartView.php';

        break;


    // ---------- CHECKOUT PAGE ----------

    case 'checkout':

        require_once MODEL_PATH . 'InventoryDB.php';
        require_once MODEL_PATH . 'CustomersDB.php';
        require_once MODEL_PATH . 'OrdersDB.php';

        require_once CONTROLLER_PATH . 'CheckoutController.php';

        // Generate a security token for checkout submissions.
        if (empty($_SESSION['csrf_token'])) {

            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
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

        require_once VIEW_PATH . 'CheckoutView.php';

        break;


    // ---------- LOGIN PAGE ----------

    case 'login':

        // TODO (authentication partner):
        // Load LoginDB.php and pass the model
        // into LoginController when authentication
        // is implemented.

        require_once CONTROLLER_PATH . 'LoginController.php';
		require_once MODEL_PATH . 'LoginDB.php';
		$loginDB = new LoginDB(connectDatabase());
		$loginController = new LoginController($loginDB);

        $page = $loginController->handleRequest();

        require_once VIEW_PATH . 'LoginView.php';

        break;


    // ---------- ADMIN HOME PAGE ----------

    case 'admin':

        require_once CONTROLLER_PATH . 'AdminHomeController.php';

        $adminHomeController = new AdminHomeController();

        $page = $adminHomeController->handleRequest();

        require_once VIEW_PATH . 'AdminHomeView.php';

        break;


    // ---------- ADMIN ORDERS PAGE ----------

    case 'orders':

        require_once MODEL_PATH . 'OrdersDB.php';
        require_once CONTROLLER_PATH . 'OrdersController.php';

        $ordersDB = new OrdersDB($conn);

        $ordersController = new OrdersController($ordersDB);

        $orders = $ordersController->handleRequest();

        require_once VIEW_PATH . 'OrdersView.php';

        break;


    // ---------- ADMIN CUSTOMERS PAGE ----------

    case 'customers':

        require_once MODEL_PATH . 'CustomersDB.php';
        require_once CONTROLLER_PATH . 'CustomersController.php';

        // Generate a security token for customer forms.
        if (empty($_SESSION['csrf_token'])) {

            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }

        $customersDB = new CustomersDB($conn);

        $customersController =
            new CustomersController($customersDB);

        $customers = $customersController->handleRequest();

        require_once VIEW_PATH . 'CustomersView.php';

        break;


    // ---------- ADMIN INVENTORY PAGE ----------

    case 'inventory':

        require_once MODEL_PATH . 'InventoryDB.php';
        require_once CONTROLLER_PATH . 'InventoryController.php';

        $inventoryDB = new InventoryDB($conn);

        $inventoryController =
            new InventoryController($inventoryDB);

        $items = $inventoryController->handleRequest();

        require_once VIEW_PATH . 'InventoryView.php';

        break;


    // ---------- ADMIN REORDER PAGE ----------

    case 'reorder':

        require_once MODEL_PATH . 'InventoryDB.php';
        require_once CONTROLLER_PATH . 'ReorderController.php';

        $inventoryDB = new InventoryDB($conn);

        $reorderController =
            new ReorderController($inventoryDB);

        $items = $reorderController->handleRequest();

        require_once VIEW_PATH . 'ReorderView.php';

        break;


case 'logout':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header('Allow: POST');

            http_response_code(405);

            exit;

        }

        if (!isset($_SESSION['logout_token']) ||

            !hash_equals($_SESSION['logout_token'],

                $_POST['logout_token'] ?? '')) {

            http_response_code(403);

            exit;

        }

        $_SESSION = [];

        session_destroy();

        header('Location: ' . BASE_URL . 'index.php?page=home');

        exit;


    // ---------- INVALID PAGE ----------

    default:

        http_response_code(404);

        echo "Page not found.";

        break;
}
