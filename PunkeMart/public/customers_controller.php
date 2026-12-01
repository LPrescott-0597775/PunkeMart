<?php

class CustomersController
{
    private CustomersDB $customers_db;

    public function __construct(CustomersDB $customersDB)
    {
        $this->customers_db = $customersDB;
    }

    public function handleRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!hash_equals($_SESSION['csrf_token'], clean('csrf_token'))) {
                $_SESSION['error_message'] = 'Invalid form submission.';
            } elseif (isset($_POST['update'])) {
                $this->updateCustomer();
            }

            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        return $this->getCustomers();
    }

    // UPDATE: change an existing customer's information.
    public function updateCustomer()
    {
        $id = clean('customerID');

        $firstName = clean('firstName');
        $lastName = clean('lastName');
        $email = clean('email', 'email');
        $phone = clean('phone');

        $shAddress = clean('shAddress');
        $shCity = clean('shCity');
        $shState = clean('shState');
        $shZip = clean('shZip');

        $biFirstName = clean('biFirstName');
        $biLastName = clean('biLastName');
        $biEmail = clean('biEmail', 'email');
        $biPhone = clean('biPhone');

        $biAddress = clean('biAddress');
        $biCity = clean('biCity');
        $biState = clean('biState');
        $biZip = clean('biZip');

        // Validation
        $errors = [];

        if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
            $errors[] = 'Invalid customer ID.';
        }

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

        // Remove hyphens before validating phone numbers.
        $phone = str_replace('-', '', $phone);
        $biPhone = str_replace('-', '', $biPhone);

        if (!preg_match('/^\d{10}$/', $phone)) {
            $errors[] = 'Please enter a valid shipping phone number.';
        }

        if (!preg_match('/^\d{10}$/', $biPhone)) {
            $errors[] = 'Please enter a valid billing phone number.';
        }

        if (!preg_match('/^\d{5}$/', $shZip)) {
            $errors[] = 'Please enter a valid shipping ZIP code.';
        }

        if (!preg_match('/^\d{5}$/', $biZip)) {
            $errors[] = 'Please enter a valid billing ZIP code.';
        }

        if (!preg_match('/^[A-Z]{2}$/', $shState) ||
            !preg_match('/^[A-Z]{2}$/', $biState)) {
            $errors[] = 'Please enter two-letter state abbreviations.';
        }

        if (!$errors) {
            try {
                // Check whether the email belongs to another customer.
                $customer = $this->customers_db->getCustomerByEmail($email);

                if ($customer && (int)$customer['customerID'] !== (int)$id) {
                    $_SESSION['error_message'] = 'This email belongs to another customer.';
                    return;
                }

                $updated = $this->customers_db->updateCustomer(
                    $id,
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

                if ($updated) {
                    $_SESSION['success_message'] = 'Customer information updated successfully.';
                } else {
                    $_SESSION['error_message'] = 'No customer information was changed.';
                }

            } catch (PDOException $e) {
                $_SESSION['error_message'] = 'ERROR updating customer information.';
            }

        } else {
            $_SESSION['error_message'] = implode(' ', $errors);
        }
    }

    // READ: retrieve all customers for the table below.
    public function getCustomers()
    {
        $customers = $this->customers_db->getAllCustomers();

        return $customers;
    }
}