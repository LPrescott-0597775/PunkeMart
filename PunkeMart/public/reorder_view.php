<!DOCTYPE html>
<html lang="en">
<head>
    <title>PunkéMart - Reorder Inventory</title>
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
        <button class="menuButton"
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false">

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
        <img src="assets/images/punkemart.svg"
             alt="PunkéMart">
    </a>

</header>


<main>

    <h2>Reorder Inventory</h2>

    <div class="add-custom-reorder-section">
        <p>Items with fewer than 10 units are listed first. Enter the quantity received to update inventory.</p>
    </div>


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


    <div class="table-responsive">

        <table class="order-table">

            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Reorder Status</th>
                    <th>Quantity Received</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!$items): ?>

                    <tr>
                        <td colspan="6">No inventory items found.</td>
                    </tr>

                <?php endif; ?>


                <?php foreach ($items as $item): ?>

                    <tr>

                        <td>
                            <?= esc($item['itemID']); ?>
                        </td>

                        <td>
                            <?= esc($item['itemName']); ?>
                        </td>

                        <td>
                            <?= esc($item['stockOnHand']); ?>
                        </td>

                        <td>
                            <?= ((int)$item['stockOnHand'] < 10 || $item['reorderStatus']) ? 'Needs reorder' : 'In stock'; ?>
                        </td>

                        <td>

                            <form method="post"
                                  action="<?= esc($_SERVER['PHP_SELF']); ?>"
                                  id="restock-<?= esc($item['itemID']); ?>">

                                <input type="hidden"
                                       name="itemID"
                                       value="<?= esc($item['itemID']); ?>">

                                <input class="reorder-input"
                                       type="number"
                                       name="quantity"
                                       min="1"
                                       max="500"
                                       step="1"
                                       value="10"
                                       required>

                            </form>

                        </td>

                        <td>

                            <button class="action-button secondary-button"
                                    type="submit"
                                    name="restock"
                                    form="restock-<?= esc($item['itemID']); ?>">
                                Add Stock
                            </button>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>


    <div class="action-buttons">

        <a href="inventory.php"
           class="action-button secondary-button">
            Back to Inventory
        </a>

    </div>

</main>


<footer>
    Copyright &copy; 2026<br>
    This page was last updated on:
    <span class="lastModified"></span>
</footer>

</div>

</body>

</html>