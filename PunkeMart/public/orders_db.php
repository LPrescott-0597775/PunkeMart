<?php

class OrdersDB
{
    private PDO $conn;

    public function __construct(PDO $connection)
    {
        $this->conn = $connection;
    }

    // CREATE: Create an order and its first order-item record.
    public function createOrder($customerID, $itemID, $quantity, $paymentType, $datePlaced)
    {
        try {
            // Find the price of the selected item.
            $itemStmt = $this->conn->prepare(
                'SELECT price FROM items WHERE itemID = :itemID'
            );
            $itemStmt->bindParam(':itemID', $itemID, PDO::PARAM_INT);
            $itemStmt->execute();

            $selectedItem = $itemStmt->fetch();

            if (!$selectedItem) {
                throw new Exception('The selected item does not exist.');
            }

            // Calculate the order total.
            $orderTotal = (float)$selectedItem['price'] * (int)$quantity;

            // Use a transaction so the order and its detail are saved together.
            $this->conn->beginTransaction();

            // Create the order header.
            $orderStmt = $this->conn->prepare(
                'INSERT INTO orders
                 (customerID, orderitemID, orderTotal, paymentType, datePlaced)
                 VALUES (:customerID, NULL, :total, :paymentType, :datePlaced)'
            );

            $orderStmt->bindParam(':customerID', $customerID, PDO::PARAM_INT);
            $orderStmt->bindParam(':total', $orderTotal);
            $orderStmt->bindParam(':paymentType', $paymentType);
            $orderStmt->bindParam(':datePlaced', $datePlaced);
            $orderStmt->execute();

            $newOrderID = $this->conn->lastInsertId();

            // Create the order's item detail.
            $orderItemStmt = $this->conn->prepare(
                'INSERT INTO orderitems (orderID, itemID, quantity)
                 VALUES (:orderID, :itemID, :quantity)'
            );

            $orderItemStmt->bindParam(':orderID', $newOrderID, PDO::PARAM_INT);
            $orderItemStmt->bindParam(':itemID', $itemID, PDO::PARAM_INT);
            $orderItemStmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $orderItemStmt->execute();

            $newOrderItemID = $this->conn->lastInsertId();

            // Update the order with the ID of its first detail row.
            $linkStmt = $this->conn->prepare(
                'UPDATE orders
                 SET orderitemID = :orderitemID
                 WHERE orderID = :orderID'
            );

            $linkStmt->bindParam(':orderitemID', $newOrderItemID, PDO::PARAM_INT);
            $linkStmt->bindParam(':orderID', $newOrderID, PDO::PARAM_INT);
            $linkStmt->execute();

            $this->conn->commit();

            return $newOrderID;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log("Database error in createOrder: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: Retrieve all customers for the customer dropdown.
    public function getAllCustomers()
    {
        try {
            $stmt = $this->conn->query(
                'SELECT customerID, firstName, lastName
                 FROM customers
                 ORDER BY lastName, firstName'
            );

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Database error in getAllCustomers: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: Retrieve inventory items for the item dropdown.
    public function getAllOrderItems()
    {
        try {
            $stmt = $this->conn->query(
                'SELECT itemID, itemName, price, stockOnHand
                 FROM items
                 ORDER BY itemName'
            );

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Database error in getAllOrderItems: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: Retrieve orders and their associated customer and item information.
    public function getAllOrders()
    {
        try {
            $stmt = $this->conn->query(
                'SELECT o.*, c.firstName, c.lastName,
                (SELECT GROUP_CONCAT(
                    CONCAT(i.itemName, " (", oi.quantity, ")")
                    SEPARATOR ", "
                )
                FROM orderitems oi
                JOIN items i ON oi.itemID = i.itemID
                WHERE oi.orderID = o.orderID) AS orderedItems
                FROM orders o
                JOIN customers c ON o.customerID = c.customerID
                ORDER BY o.orderID DESC'
            );

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Database error in getAllOrders: " . $e->getMessage());
            throw $e;
        }
    }

    // UPDATE: Change an order's administrative details.
    public function updateOrder($id, $paymentType, $orderTotal, $trackingID, $carrier, $dateDelivery)
    {
        try {
            $stmt = $this->conn->prepare(
                'UPDATE orders
                 SET paymentType = :paymentType,
                     orderTotal = :orderTotal,
                     trackingID = :trackingID,
                     carrier = :carrier,
                     dateDelivery = :dateDelivery
                 WHERE orderID = :id'
            );

            $stmt->bindParam(':paymentType', $paymentType);
            $stmt->bindParam(':orderTotal', $orderTotal);

            $stmt->bindValue(
                ':trackingID',
                $trackingID === '' ? null : $trackingID,
                $trackingID === '' ? PDO::PARAM_NULL : PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':carrier',
                $carrier === '' ? null : $carrier,
                $carrier === '' ? PDO::PARAM_NULL : PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':dateDelivery',
                $dateDelivery === '' ? null : $dateDelivery,
                $dateDelivery === '' ? PDO::PARAM_NULL : PDO::PARAM_STR
            );

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        } catch (PDOException $e) {
            error_log("Database error in updateOrder: " . $e->getMessage());
            throw $e;
        }
    }

    // DELETE: Delete order-item details before deleting the order.
    public function deleteOrder($id)
    {
        try {
            $this->conn->beginTransaction();

            // Remove the header's reference to its first item before deleting details.
            $unlink = $this->conn->prepare('UPDATE orders SET orderitemID = NULL WHERE orderID = :id');
            $unlink->execute(['id' => $id]);

            // Delete the detail rows first because they reference the order.
            $detailStmt = $this->conn->prepare(
                'DELETE FROM orderitems WHERE orderID = :id'
            );
            $detailStmt->bindParam(':id', $id, PDO::PARAM_INT);
            $detailStmt->execute();

            // Delete the order header.
            $orderStmt = $this->conn->prepare(
                'DELETE FROM orders WHERE orderID = :id'
            );
            $orderStmt->bindParam(':id', $id, PDO::PARAM_INT);
            $orderStmt->execute();

            $deleted = $orderStmt->rowCount();

            $this->conn->commit();

            return $deleted;

        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log("Database error in deleteOrder: " . $e->getMessage());
            throw $e;
        }
    }
}
?>
