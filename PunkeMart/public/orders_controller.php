<?php
class OrdersController
{
    private OrdersDB $orders_db;

    public function __construct(OrdersDB $ordersDB)
    {
        $this->orders_db = $ordersDB;
    }

public function handleRequest()

{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['update'])) {
            $this->updateOrder();
    } elseif (isset($_POST['delete'])) {
        $this->deleteOrder();
    }
    // Redirect after POST to prevent form submission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
    }
    // Return data for display
    return $this->getOrders();
}

// UPDATE: edit an existing order.
public function updateOrder() {
    // Available payment methods for updating orders.
    $paymentTypes = ['Credit Card', 'Paypal', 'Apple Pay'];

    // Collect and clean form information.
    $id = clean('orderID', 'int');
    $paymentType = clean('paymentType');
    $orderTotal = clean('orderTotal', 'float');
    $trackingID = clean('trackingID');
    $carrier = clean('carrier', 'int');
    $dateDelivery = clean('dateDelivery');

    // Validation
    $errors = [];
    if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) $errors[] = 'Invalid order ID.';
    if (!in_array($paymentType, $paymentTypes, true)) $errors[] = 'Please select a valid payment type.';
    if (!is_numeric($orderTotal) || $orderTotal < 0) $errors[] = 'Order total must be zero or greater.';
    if ($carrier !== '' && filter_var($carrier, FILTER_VALIDATE_INT) === false) $errors[] = 'Carrier must be a whole number.';

    if (!$errors) {
        try {
            $this->orders_db->updateOrder(
                $id,
                $paymentType,
                $orderTotal,
                $trackingID,
                $carrier,
                $dateDelivery
            );
            $_SESSION['success_message'] = 'Order updated successfully.';
        } catch (PDOException $e) {
            $_SESSION['error_message'] = 'ERROR updating order.';
        }
    } else $_SESSION['error_message'] = implode(' ', $errors);
}

// DELETE: Remove an order.
public function deleteOrder() {
    $id = clean('orderID', 'int');

    if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
        $_SESSION['error_message'] = 'Invalid order ID.';
    } else{
        try{ $deleted = $this->orders_db->deleteOrder($id);
            $_SESSION['success_message'] = $deleted ? 'Order successfully deleted.' : 'No matching order was found.'; 
        } catch (PDOException $e) {
            $_SESSION['error_message'] = 'Error deleting order.';
        
        }
    }
}

// READ: retrieve all orders for the table below.
public function getOrders() {
$orders = $this->orders_db->getAllOrders();
    return $orders;
 }

}
