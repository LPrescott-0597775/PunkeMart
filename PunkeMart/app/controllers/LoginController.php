<?php
// Controller: handles requests, validates input and prepares view data.

class LoginController
{
    private LoginDB $loginDB;

    public function __construct(LoginDB $loginDB)
    {
        $this->loginDB = $loginDB;
    }

    public function handleRequest(): array
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = clean('username');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Enter your username and password.';
            } else {
                try {
                    $user = $this->loginDB->getUser($username);

                    if ($user && password_verify($password, $user['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['logout_token'] = bin2hex(random_bytes(32));

                        $page = $user['role'] === 'admin' ? 'admin' : 'home';
                        header('Location: ' . BASE_URL . 'index.php?page=' . $page);
                        exit;
                    }

                    $error = 'Invalid username or password.';
                } catch (PDOException $e) {
                    $error = 'Unable to log in. Please try again later.';
                }
            }
        }

        return [
            'title' => 'PunkéMart - Login',
            'error' => $error,
        ];
    }
}