<?php

class LoginDB
{
    private PDO $conn;

    public function __construct(PDO $connection)
    {
        $this->conn = $connection;
    }

    public function getUser(string $username): array|false
    {
        try {
            $stmt = $this->conn->prepare(
                'SELECT * FROM users WHERE username = :username'
            );
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            throw $e;
        }
    }
}