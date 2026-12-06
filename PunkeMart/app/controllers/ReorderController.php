<?php
// Controller: handles requests, validates input and prepares view data.

class ReorderController
{
    private InventoryDB $inventory_db;

    public function __construct(InventoryDB $inventoryDB)
    {
        $this->inventory_db = $inventoryDB;
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['restock'])) {
                $this->restockItem();
            }

            header("Location: " . BASE_URL . 'index.php?page=reorder');
            exit;
        }

        return $this->getItems();
    }

    // UPDATE: add the received quantity to stockOnHand.
    public function restockItem()
    {
        $id = clean('itemID');
        $quantity = clean('quantity');

        // Validation
        $errors = [];

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            $errors[] = 'Choose a valid item.';
        }

        if (!filter_var($quantity, FILTER_VALIDATE_INT) ||
            $quantity < 1 || $quantity > 500) {
            $errors[] = 'Enter a whole number between 1 and 500.';
        }

        if (!$errors) {
            try {
                $updated = $this->inventory_db->restockItem(
                    $id,
                    $quantity
                );

                if ($updated) {
                    $_SESSION['success_message'] = 'Inventory restocked successfully.';
                } else {
                    $_SESSION['error_message'] = 'No matching item was found.';
                }

            } catch (PDOException $e) {
                $_SESSION['error_message'] = 'ERROR updating inventory.';
            }

        } else {
            $_SESSION['error_message'] = implode(' ', $errors);
        }
    }

    // READ: retrieve all items for the reorder table.
    public function getItems()
    {
        $items = $this->inventory_db->getReorderItems();

        return $items;
    }
}