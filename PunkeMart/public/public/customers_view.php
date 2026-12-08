<!DOCTYPE html>
<html lang="en">
<head>
    <title>PunkéMart - Customers</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/images.css">
    <link rel="stylesheet" href="assets/css/shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="assets/scripts/global.js" defer></script>
    <script src="assets/scripts/navigation.js" defer></script>
    <script src="assets/scripts/customers.js" defer></script>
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
            <img src="assets/images/punkemart.svg" alt="PunkéMart">
        </a>
    </header>

    <main>

        <h2>Customers</h2>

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


        <!-- Search Customers Section -->

        <section class="add-custom-reorder-section">
            <h3>Search Customers</h3>

            <div class="form-field">
                <label for="customerSearch">Search customers</label>

                <input type="search"
                       id="customerSearch"
                       placeholder="Search by customer ID, name, or email..."
                       aria-controls="customerLogBody">
            </div>

            <p id="customerSearchStatus" role="status"></p>
        </section>


        <!-- Customer Log Section -->

        <h3>Customer Log</h3>

        <div class="table-responsive">

            <table class="order-table">

                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Customer</th>
                        <th>Shipping Information</th>
                        <th>Billing Information</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="customerLogBody">

                    <?php if (!$customers): ?>
                        <tr>
                            <td colspan="5">No customers found.</td>
                        </tr>
                    <?php endif; ?>


                    <?php foreach ($customers as $customer): ?>

                        <tr class="customer-row">

                            <td>
                                <?= esc($customer['customerID']); ?>
                            </td>

                            <td>
                                <?= esc($customer['firstName'] . ' ' . $customer['lastName']); ?>
                                <br>
                                <?= esc($customer['email']); ?>
                                <br>
                                <?= esc($customer['phone']); ?>
                            </td>

                            <td>
                                <?= esc($customer['shAddress']); ?>
                                <br>
                                <?= esc($customer['shCity']); ?>,
                                <?= esc($customer['shState']); ?>
                                <?= esc($customer['shZip']); ?>
                            </td>

                            <td>
                                <?= esc($customer['biFirstName'] . ' ' . $customer['biLastName']); ?>
                                <br>
                                <?= esc($customer['biEmail']); ?>
                                <br>
                                <?= esc($customer['biPhone']); ?>
                                <br>
                                <?= esc($customer['biAddress']); ?>
                                <br>
                                <?= esc($customer['biCity']); ?>,
                                <?= esc($customer['biState']); ?>
                                <?= esc($customer['biZip']); ?>
                            </td>

                            <td>

                                <details>

                                    <summary>Edit Customer</summary>

                                    <form method="post"
                                          action="<?= esc($_SERVER['PHP_SELF']); ?>"
                                          class="order-edit-form">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= esc($_SESSION['csrf_token']); ?>">

                                        <input type="hidden"
                                               name="customerID"
                                               value="<?= esc($customer['customerID']); ?>">


                                        <h4>Shipping Information</h4>

                                        <label>
                                            First Name
                                            <input type="text" name="firstName"
                                                   value="<?= esc($customer['firstName']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            Last Name
                                            <input type="text" name="lastName"
                                                   value="<?= esc($customer['lastName']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            Email
                                            <input type="email" name="email"
                                                   value="<?= esc($customer['email']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            Phone
                                            <input type="tel" name="phone"
                                                   value="<?= esc($customer['phone']); ?>"
                                                   maxlength="12" required>
                                        </label>
                                        <br>

                                        <label>
                                            Address
                                            <input type="text" name="shAddress"
                                                   value="<?= esc($customer['shAddress']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            City
                                            <input type="text" name="shCity"
                                                   value="<?= esc($customer['shCity']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            State
                                            <input type="text" name="shState"
                                                   value="<?= esc($customer['shState']); ?>"
                                                   maxlength="2" required>
                                        </label>
                                        <br>

                                        <label>
                                            ZIP Code
                                            <input type="text" name="shZip"
                                                   value="<?= esc($customer['shZip']); ?>"
                                                   inputmode="numeric"
                                                   maxlength="5" required>
                                        </label>
                                        <br>


                                        <h4>Billing Information</h4>

                                        <label>
                                            First Name
                                            <input type="text" name="biFirstName"
                                                   value="<?= esc($customer['biFirstName']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            Last Name
                                            <input type="text" name="biLastName"
                                                   value="<?= esc($customer['biLastName']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            Email
                                            <input type="email" name="biEmail"
                                                   value="<?= esc($customer['biEmail']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            Phone
                                            <input type="tel" name="biPhone"
                                                   value="<?= esc($customer['biPhone']); ?>"
                                                   maxlength="12" required>
                                        </label>
                                        <br>

                                        <label>
                                            Address
                                            <input type="text" name="biAddress"
                                                   value="<?= esc($customer['biAddress']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            City
                                            <input type="text" name="biCity"
                                                   value="<?= esc($customer['biCity']); ?>"
                                                   maxlength="100" required>
                                        </label>
                                        <br>

                                        <label>
                                            State
                                            <input type="text" name="biState"
                                                   value="<?= esc($customer['biState']); ?>"
                                                   maxlength="2" required>
                                        </label>
                                        <br>

                                        <label>
                                            ZIP Code
                                            <input type="text" name="biZip"
                                                   value="<?= esc($customer['biZip']); ?>"
                                                   inputmode="numeric"
                                                   maxlength="5" required>
                                        </label>
                                        <br>

                                        <button class="action-button secondary-button"
                                                type="submit"
                                                name="update">
                                            Update
                                        </button>

                                    </form>

                                </details>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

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