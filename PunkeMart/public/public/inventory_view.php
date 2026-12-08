<!DOCTYPE html>
<html lang="en">

<head>
    <title>PunkeMart - Inventory</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/images.css">
    <link rel="stylesheet" href="assets/css/shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="assets/scripts/global.js" defer></script>
    <script src="assets/scripts/navigation.js" defer></script>
</head>

<body>
<div id="wrapper">

    <header>
        <nav>
            <button class="menuButton" type="button" aria-label="Open navigation menu" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <div class="nav-mobile">
                <a href="orders.php">View Orders</a>
                <a href="customers.php">View Customers</a>
                <a href="inventory.php">View Inventory</a>
                <a href="reorder.php">Re-Order Inventory</a>
                <a href="index.php">Return to Public Site</a>
            </div>
        </nav>

        <a href="admin_home.php" class="logo">
            <img src="assets/images/punkemart.svg" alt="PunkéMart">
        </a>
    </header>

    <main>
        <h2>Inventory</h2>

        <!-- Success and Error Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <p class="textContainer">
                <?= esc($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <p class="textContainer">
                <?= esc($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
            </p>
        <?php endif; ?>

        <!-- Add Inventory Item Section -->
        <section class="add-custom-reorder-section">
            <h3>Add Inventory Item</h3>

            <form method="post" action="<?= esc($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
                <div class="checkout-form-grid">

                    <div class="form-field full-width">
                        <label for="image">Item Photo</label>
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
                    </div>

                    <div class="form-field">
                        <label for="itemName">Item Name</label>
                        <input id="itemName" name="itemName" maxlength="100" required>
                    </div>

                    <div class="form-field">
                        <label for="price">Price</label>
                        <input id="price" name="price" type="number" min="0" step="0.01" required>
                    </div>

                    <div class="form-field">
                        <label for="stockOnHand">Stock on Hand</label>
                        <input id="stockOnHand" name="stockOnHand" type="number" min="0" step="1" required>
                    </div>

                    <div class="form-field full-width">
                        <label for="description">Description</label>
                        <input id="description" name="description" maxlength="1000" required>
                    </div>

                </div>

                <p>
                    <label>
                        <input type="checkbox" name="reorderStatus" value="1">
                        Mark for reorder
                    </label>
                </p>

                <button class="action-button primary-button" type="submit" name="insert">
                    Add Item
                </button>
            </form>
        </section>

        <!-- Current Inventory Section -->
        <h3>Current Inventory</h3>

        <div class="table-responsive">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Item</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Reorder</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$items): ?>
                        <tr>
                            <td colspan="8">No inventory items have been added yet.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= esc($item['itemID']); ?></td>
                            <td><?php if (!empty($item['image'])): ?>
                                <img src="<?= esc($item['image']); ?>"alt="<?= esc($item['itemName']); ?>" class="inventory-image">
                                <?php else: ?>No image<?php endif; ?></td>
                            <td><?= esc($item['itemName']); ?></td>
                            <td><?= esc($item['description']); ?></td>
                            <td>$<?= number_format((float)$item['price'], 2); ?></td>
                            <td><?= esc($item['stockOnHand']); ?></td>
                            <td><?= $item['reorderStatus'] ? 'Yes' : 'No'; ?></td>

                            <td>
                                <!-- Update and Delete Inventory Items -->
                                <form method="post" action="<?= esc($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data" class="inventory-edit-form">

                                    <input type="hidden" name="itemID" value="<?= esc($item['itemID']); ?>">
                                    <label>
                                        Replace Photo
                                        <input name="image" type="file" accept="image/jpeg,image/png,image/webp">
                                    </label><br>

                                    
                                    <label>
                                        Name
                                        <input name="itemName" value="<?= esc($item['itemName']); ?>" required>
                                    </label><br>

                                    <label>
                                        Description
                                        <input name="description" value="<?= esc($item['description']); ?>" required>
                                    </label><br>

                                    <label>
                                        Price
                                        <input name="price" type="number" min="0" step="0.01"
                                            value="<?= esc($item['price']); ?>" required>
                                    </label><br>

                                    <label>
                                        Stock
                                        <input name="stockOnHand" type="number" min="0" step="1"
                                            value="<?= esc($item['stockOnHand']); ?>" required>
                                    </label><br>

                                    <label>
                                        <input type="checkbox" name="reorderStatus" value="1"
                                            <?= $item['reorderStatus'] ? 'checked' : ''; ?>>
                                        Reorder
                                    </label><br>

                                    <div class="inventory-actions">
                                        <button class="action-button secondary-button" type="submit" name="update">
                                            Update
                                        </button>

                                        <button class="action-button secondary-button" type="submit" name="delete"
                                            onclick="return confirm('Delete this item?')">
                                            Delete
                                        </button>
                                    </div>

                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Reorder Inventory Navigation -->
        <p>
            <a class="action-button secondary-button" href="reorder.php">
                Go to Reorder Inventory
            </a>
        </p>
    </main>

    <footer>
        Copyright &copy; 2026
        <br>
        This page was last updated on:
        <span class="lastModified"></span>
    </footer>

</div>
</body>

</html>
