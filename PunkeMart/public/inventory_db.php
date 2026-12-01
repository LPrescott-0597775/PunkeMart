
<?php

class InventoryDB
{
    private PDO $conn;

    public function __construct(PDO $connection)
    {
        $this->conn = $connection;
    }

    // CREATE: add a new inventory item.
    public function createItem($image, $name, $description, $price, $stock, $reorderStatus)
    {
        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO items
                (image, itemName, description, price, stockOnHand, reorderStatus)
                VALUES (:image, :name, :description, :price, :stock, :reorderStatus)'
            );

            $stmt->bindParam(':image', $image);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':reorderStatus', $reorderStatus, PDO::PARAM_INT);

            $stmt->execute();

            return $this->conn->lastInsertId();

        } catch (PDOException $e) {
            error_log("Database error in createItem: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: retrieve all inventory items.
    public function getAllItems()
    {
        try {
            $stmt = $this->conn->query('SELECT * FROM items ORDER BY itemID');

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Database error in getAllItems: " . $e->getMessage());
            throw $e;
        }
    }

    // READ: retrieve an individual inventory item.
public function getItemById($id)
{
    try {
        $stmt = $this->conn->prepare(
            'SELECT * FROM items WHERE itemID = :id'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();

    } catch (PDOException $e) {
        error_log("Database error in getItemById: " . $e->getMessage());
        throw $e;
    }
}

// READ: retrieve inventory with low-stock items listed first.
public function getReorderItems()
{
    try {
        $stmt = $this->conn->prepare(
            'SELECT * FROM items
            ORDER BY (stockOnHand < 10) DESC, itemName'
        );

        $stmt->execute();

        return $stmt->fetchAll();

    } catch (PDOException $e) {
        error_log("Database error in getReorderItems: " . $e->getMessage());
        throw $e;
    }
}

// UPDATE: add the received quantity to stockOnHand.
public function restockItem($id, $quantity)
{
    try {
        $stmt = $this->conn->prepare(
            'UPDATE items
            SET stockOnHand = stockOnHand + :quantity,
                reorderStatus = CASE
                    WHEN stockOnHand < 10 THEN 1 ELSE 0 END
            WHERE itemID = :id'
        );

        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount();

    } catch (PDOException $e) {
        error_log("Database error in restockItem: " . $e->getMessage());
        throw $e;
    }
}

    // UPDATE: change an existing item.
    public function updateItem($id, $image, $name, $description, $price, $stock, $reorderStatus)
    {
        try {
            $stmt = $this->conn->prepare(
                'UPDATE items
                SET image = :image,
                    itemName = :name,
                    description = :description,
                    price = :price,
                    stockOnHand = :stock,
                    reorderStatus = :reorderStatus
                WHERE itemID = :id'
            );

            $stmt->bindParam(':image', $image);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':stock', $stock);
            $stmt->bindParam(':reorderStatus', $reorderStatus, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        } catch (PDOException $e) {
            error_log("Database error in updateItem: " . $e->getMessage());
            throw $e;
        }
    }

    // UPDATE: reduce inventory after a purchase.
    public function reduceStock($id, $quantity)
    {
        try {
            $stmt = $this->conn->prepare(
                'UPDATE items
                 SET stockOnHand = stockOnHand - :quantity
                 WHERE itemID = :id
                 AND stockOnHand >= :requiredQuantity'
            );

            $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':requiredQuantity', $quantity, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount();

        } catch (PDOException $e) {
            error_log("Database error in reduceStock: " . $e->getMessage());
            throw $e;
        }
    }

    // DELETE: remove an inventory item.
    public function deleteItem($id)
    {
        try {
            $stmt = $this->conn->prepare('DELETE FROM items WHERE itemID = :id');
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount();

        } catch (PDOException $e) {
            error_log("Database error in deleteItem: " . $e->getMessage());
            throw $e;
        }
    }
}

