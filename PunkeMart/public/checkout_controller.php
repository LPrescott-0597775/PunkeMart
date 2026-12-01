<?php

class CheckoutController
{
    private InventoryDB $inventory_db;
    private CustomersDB $customers_db;
    private OrdersDB $orders_db;
    private PDO $conn;

    public function __construct(
        InventoryDB $inventoryDB,
        CustomersDB $customersDB,
        OrdersDB $ordersDB,
        PDO $connection
    )
    {
        $this->inventory_db = $inventoryDB;
        $this->customers_db = $customersDB;
        $this->orders_db = $ordersDB;
        $this->conn = $connection;
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if (!hash_equals($_SESSION['csrf_token'], clean('csrf_token'))) {
                $_SESSION['error_message'] = 'Invalid form submission.';
            } elseif (isset($_POST['place_order'])) {
                $this->createOrder();
            }

            // Redirect after POST to prevent duplicate form submission.
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        return [
            'title' => 'Checkout | PunkéMart',
            'heading' => 'Checkout'
        ];
    }

    // CREATE: save a new customer order.
    public function createOrder()
    {
        $firstName = clean('shipping-first-name');
        $lastName = clean('shipping-last-name');
        $email = clean('shipping-email', 'email');
        $phone = clean('shipping-phone');

        $shAddress = clean('shipping-address');
        $shCity = clean('shipping-city');
        $shState = clean('shipping-state');
        $shZip = clean('shipping-zip');

        $biFirstName = clean('billing-first-name');
        $biLastName = clean('billing-last-name');
        $biEmail = clean('billing-email', 'email');
        $biPhone = clean('billing-phone');

        $biAddress = clean('billing-address');
        $biCity = clean('billing-city');
        $biState = clean('billing-state');
        $biZip = clean('billing-zip');

        $paymentType = clean('payment-method');
        $datePlaced = date('Y-m-d');

        $cart = json_decode(clean('cart'), true);

        // Validation
        $errors = [];

        if ($firstName === '' || $lastName === '' ||
            $shAddress === '' || $shCity === '' || $shState === '') {
            $errors[] = 'Please complete all shipping information.';
        }

        if ($biFirstName === '' || $biLastName === '' ||
            $biAddress === '' || $biCity === '' || $biState === '') {
            $errors[] = 'Please complete all billing information.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid shipping email.';
        }

        if (!filter_var($biEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid billing email.';
        }

        if (!preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone)) {
            $errors[] = 'Please enter a valid shipping phone number.';
        }

        if (!preg_match('/^\d{3}-\d{3}-\d{4}$/', $biPhone)) {
            $errors[] = 'Please enter a valid billing phone number.';
        }

        if (!preg_match('/^\d{5}$/', $shZip)) {
            $errors[] = 'Please enter a valid shipping ZIP code.';
        }

        if (!preg_match('/^\d{5}$/', $biZip)) {
            $errors[] = 'Please enter a valid billing ZIP code.';
        }

        $paymentTypes = ['Credit Card', 'Paypal', 'Apple Pay'];

        if (!in_array($paymentType, $paymentTypes, true)) {
            $errors[] = 'Please select a payment method.';
        }

        if (!is_array($cart) || empty($cart)) {
            $errors[] = 'Your shopping cart is empty.';
        }

        // Retrieve item information and calculate the order total.
        $orderTotal = 0;
        $orderItems = [];

        if (!$errors) {
            foreach ($cart as $cartItem) {

                $id = filter_var(
                    $cartItem['number'] ?? '',
                    FILTER_VALIDATE_INT
                );

                $quantity = filter_var(
                    $cartItem['quantity'] ?? '',
                    FILTER_VALIDATE_INT
                );

                if (!$id || $id < 1 || !$quantity || $quantity < 1) {
                    $errors[] = 'Invalid item or quantity.';
                    break;
                }

                $item = $this->inventory_db->getItemById($id);

                if (!$item) {
                    $errors[] = 'An item in your cart is no longer available.';
                    break;
                }

                if (isset($orderItems[$id])) {
                    $quantity += $orderItems[$id]['quantity'];
                }

                if ($quantity > $item['stockOnHand']) {
                    $errors[] = 'Insufficient stock for ' . $item['itemName'] . '.';
                    break;
                }

                $orderItems[$id] = [
                    'itemID' => $id,
                    'quantity' => $quantity,
                    'price' => $item['price']
                ];
            }

            foreach ($orderItems as $item) {
                $orderTotal += $item['price'] * $item['quantity'];
            }
        }

        if (!$errors) {
            try {
                $this->conn->beginTransaction();

                // Retrieve an existing customer by email.
                $customer = $this->customers_db->getCustomerByEmail($email);

                if ($customer) {
                    $customerID = $customer['customerID'];
                } else {
                    // Remove hyphens before saving phone numbers.
                    $phone = str_replace('-', '', $phone);
                    $biPhone = str_replace('-', '', $biPhone);

                    $customerID = $this->customers_db->createCustomer(
                        $firstName,
                        $lastName,
                        $email,
                        $phone,
                        $shAddress,
                        $shCity,
                        $shState,
                        $shZip,
                        $biFirstName,
                        $biLastName,
                        $biEmail,
                        $biPhone,
                        $biAddress,
                        $biCity,
                        $biState,
                        $biZip
                    );
                }

                // Create the order and its order items.
                $orderID = $this->orders_db->createOrder(
                    $customerID,
                    $orderItems,
                    $orderTotal,
                    $paymentType,
                    $datePlaced
                );

                // Reduce inventory quantities.
                foreach ($orderItems as $item) {
                    $updated = $this->inventory_db->reduceStock(
                        $item['itemID'],
                        $item['quantity']
                    );

                    if (!$updated) {
                        $this->conn->rollBack();
                        $_SESSION['error_message'] = 'Insufficient inventory to complete your order.';
                        return;
                    }
                }

                $this->conn->commit();

                $_SESSION['order_confirmation'] = $orderID;
                $_SESSION['success_message'] = 'Order placed successfully.';

            } catch (Exception $e) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollBack();
                }

                error_log("Error creating order: " . $e->getMessage());
                $_SESSION['error_message'] = 'ERROR creating order.';
            }

        } else {
            $_SESSION['error_message'] = implode(' ', $errors);
        }
    }
}