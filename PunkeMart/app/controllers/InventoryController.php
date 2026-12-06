<?php
// Controller: handles requests, validates input and prepares view data.
class InventoryController
{
    private InventoryDB $inventory_db;

    public function __construct(InventoryDB $inventoryDB)
    {
        $this->inventory_db = $inventoryDB;
    }

public function handleRequest()

{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['insert'])) {
            $this->createItem();
    } elseif (isset($_POST['update'])) {
        $this->updateItem();
    } elseif (isset($_POST['delete'])) {
        $this->deleteItem();
    }
    // Redirect after POST to prevent form submission
    header("Location: " . BASE_URL . 'index.php?page=inventory');
    exit;
    }
    // Return data for display
    return $this->getItems();
}
// CREATE: save a new inventory item.
public function createItem() {
    $name = clean('itemName');
    $description = clean('description');
    $price = clean('price', 'float');
    $stock = clean('stockOnHand');
    $reorderStatus = isset($_POST['reorderStatus']) ? 1 : 0;

    // Validation
    $errors = [];

    if ($name === '') $errors[] = 'Please enter an item name.';
    if ($description === '') $errors[] = 'Please enter an item description.';
    if (!is_numeric($price) || $price < 0) $errors[] = 'Price must be zero or greater.';
    if ($stock === '' || filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) $errors[] = 'Stock must be a whole number of zero or greater.';

    if (!$errors) {
        $image = null;

        try {
            $image = $this->uploadImage();

            if ($image === null) {
                throw new RuntimeException('Please upload an item image.');
            }

            $this->inventory_db->createItem(
                $image,
                $name,
                $description,
                $price,
                $stock,
                $reorderStatus
            );

            $_SESSION['success_message'] = 'Item added successfully.';

        } catch (PDOException $e) {
            if ($image !== null) {
                unlink(PUBLIC_PATH . '/' . $image);
            }

            $_SESSION['error_message'] = 'ERROR creating item.';

        } catch (RuntimeException $e) {
            $_SESSION['error_message'] = $e->getMessage();
        }

    } else {
        $_SESSION['error_message'] = implode(' ', $errors);
    }
}

// UPDATE: change an existing item using its primary key.
public function updateItem() {
    $id = clean('itemID', 'int');
    $name = clean('itemName');
    $description = clean('description');
    $price = clean('price', 'float');
    $stock = clean('stockOnHand');
    $reorderStatus = isset($_POST['reorderStatus']) ? 1 : 0;

    // Validation
    $errors = [];

    if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) $errors[] = 'Invalid item ID.';
    if ($name === '') $errors[] = 'Please enter an item name.';
    if ($description === '') $errors[] = 'Please enter a description.';
    if (!is_numeric($price) || $price < 0) $errors[] = 'Price must be zero or greater.';
    if ($stock === '' || filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) $errors[] = 'Stock must be a whole number of zero or greater.';

    if (!$errors) {
        $newImage = null;

        try {
            // Retrieve the existing item.
            $item = $this->inventory_db->getItemById($id);

            if (!$item) {
                $_SESSION['error_message'] = 'No matching item was found.';
                return;
            }

            // Keep the existing image unless a new one is uploaded.
            $newImage = $this->uploadImage();
            $image = $newImage ?? $item['image'];

            $this->inventory_db->updateItem(
                $id,
                $image,
                $name,
                $description,
                $price,
                $stock,
                $reorderStatus
            );

            $_SESSION['success_message'] = 'Item updated successfully.';

        } catch (PDOException $e) {
            if ($newImage !== null) {
                unlink(PUBLIC_PATH . '/' . $newImage);
            }

            $_SESSION['error_message'] = 'ERROR updating item.';

        } catch (RuntimeException $e) {
            $_SESSION['error_message'] = $e->getMessage();
        }

    } else {
        $_SESSION['error_message'] = implode(' ', $errors);
    }
}

// DELETE: a product cannot be deleted while an order item references it.
public function deleteItem() {
    $id = clean('itemID', 'int');
    try {
        $deleted = $this->inventory_db->deleteItem($id);

        $_SESSION['success_message'] = $deleted ? 'Item deleted successfully.' : 'No matching item was found.';
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $_SESSION['error_message'] = 'This item cannot be deleted because it is attached to an order.';
    } else {
        $_SESSION['error_message'] = 'ERROR deleting item.';
    }
    }
}

// UPLOAD: save the item image and return its file location.
private function uploadImage()
{
    if (!isset($_FILES['image']) ||
        $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('ERROR uploading image.');
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $fileType = mime_content_type($_FILES['image']['tmp_name']);

    if (!isset($allowedTypes[$fileType])) {
        throw new RuntimeException('Please upload a JPG, PNG, or WEBP image.');
    }

    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Image must be 5 MB or smaller.');
    }

    $fileName = uniqid('item_') . '.' . $allowedTypes[$fileType];
    $image = 'assets/images/' . $fileName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], PUBLIC_PATH . '/' . $image)) {
        throw new RuntimeException('ERROR saving image.');
    }

    return $image;
}

// READ: retrieve all items for the table below.
public function getItems() {
$items = $this->inventory_db->getAllItems();
    return $items;
 }

}
