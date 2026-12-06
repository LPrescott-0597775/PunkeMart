<!DOCTYPE html>
<html lang="en">
<head>
    <title>PunkéMart - Reorder Inventory</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= STYLE_URL ?>styles.css">
    <link rel="stylesheet" href="<?= STYLE_URL ?>images.css">
    <link rel="stylesheet" href="<?= STYLE_URL ?>shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="<?= SCRIPT_URL ?>global.js" defer></script>
    <script src="<?= SCRIPT_URL ?>navigation.js" defer></script>
</head>

<body>
<div id="wrapper">

<?php require PARTIAL_PATH . 'header.php'; ?>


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
                                  action="<?= esc(BASE_URL . 'index.php?page=reorder'); ?>"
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

        <a href="<?= BASE_URL ?>index.php?page=inventory"
           class="action-button secondary-button">
            Back to Inventory
        </a>

    </div>

</main>


<?php require PARTIAL_PATH . 'footer.php'; ?>

</div>

</body>

</html>