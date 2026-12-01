<?php

class CustomersDB
{
    private PDO $conn;

    public function __construct(PDO $connection)
    {
        $this->conn = $connection;
    }

    // CREATE: save a new customer.
    public function createCustomer(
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
    )
    {
        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO customers
                (firstName, lastName, email, phone,
                 shAddress, shCity, shState, shZip,
                 biFirstName, biLastName, biEmail, biPhone,
                 biAddress, biCity, biState, biZip)
                VALUES
                (:firstName, :lastName, :email, :phone,
                 :shAddress, :shCity, :shState, :shZip,
                 :biFirstName, :biLastName, :biEmail, :biPhone,
                 :biAddress, :biCity, :biState, :biZip)'
            );

            $stmt->bindValue(':firstName', $firstName);
            $stmt->bindValue(':lastName', $lastName);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':phone', $phone);
            $stmt->bindValue(':shAddress', $shAddress);
            $stmt->bindValue(':shCity', $shCity);
            $stmt->bindValue(':shState', $shState);
            $stmt->bindValue(':shZip', $shZip);
            $stmt->bindValue(':biFirstName', $biFirstName);
            $stmt->bindValue(':biLastName', $biLastName);
            $stmt->bindValue(':biEmail', $biEmail);
            $stmt->bindValue(':biPhone', $biPhone);
            $stmt->bindValue(':biAddress', $biAddress);
            $stmt->bindValue(':biCity', $biCity);
            $stmt->bindValue(':biState', $biState);
            $stmt->bindValue(':biZip', $biZip);

            $stmt->execute();

            return (int)$this->conn->lastInsertId();

        } catch (PDOException $e) {
            error_log("Database error in createCustomer: " . $e->getMessage());
            throw $e;
        }
    }


    // READ: retrieve an existing customer by email.
    public function getCustomerByEmail($email)
    {
        try {
            $stmt = $this->conn->prepare(
                'SELECT * FROM customers WHERE email = :email'
            );

            $stmt->bindValue(':email', $email);

            $stmt->execute();

            return $stmt->fetch();

        } catch (PDOException $e) {
            error_log("Database error in getCustomerByEmail: " . $e->getMessage());
            throw $e;
        }
    }


    // READ: retrieve all customers.
    public function getAllCustomers()
    {
        try {
            $stmt = $this->conn->prepare(
                'SELECT * FROM customers
                 ORDER BY lastName, firstName'
            );

            $stmt->execute();

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            error_log("Database error in getAllCustomers: " . $e->getMessage());
            throw $e;
        }
    }


    // UPDATE: change an existing customer's information.
    public function updateCustomer(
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
    )
    {
        try {
            $stmt = $this->conn->prepare(
                'UPDATE customers
                 SET firstName = :firstName,
                     lastName = :lastName,
                     email = :email,
                     phone = :phone,
                     shAddress = :shAddress,
                     shCity = :shCity,
                     shState = :shState,
                     shZip = :shZip,
                     biFirstName = :biFirstName,
                     biLastName = :biLastName,
                     biEmail = :biEmail,
                     biPhone = :biPhone,
                     biAddress = :biAddress,
                     biCity = :biCity,
                     biState = :biState,
                     biZip = :biZip
                 WHERE customerID = :id'
            );

            $stmt->bindValue(':firstName', $firstName);
            $stmt->bindValue(':lastName', $lastName);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':phone', $phone);
            $stmt->bindValue(':shAddress', $shAddress);
            $stmt->bindValue(':shCity', $shCity);
            $stmt->bindValue(':shState', $shState);
            $stmt->bindValue(':shZip', $shZip);
            $stmt->bindValue(':biFirstName', $biFirstName);
            $stmt->bindValue(':biLastName', $biLastName);
            $stmt->bindValue(':biEmail', $biEmail);
            $stmt->bindValue(':biPhone', $biPhone);
            $stmt->bindValue(':biAddress', $biAddress);
            $stmt->bindValue(':biCity', $biCity);
            $stmt->bindValue(':biState', $biState);
            $stmt->bindValue(':biZip', $biZip);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount();

        } catch (PDOException $e) {
            error_log("Database error in updateCustomer: " . $e->getMessage());
            throw $e;
        }
    }
}