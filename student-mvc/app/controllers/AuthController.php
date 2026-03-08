<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $pdo;
    private $userModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    private function render($view, $data = [])
    {
        $data['view'] = $view;
        extract($data);
        require __DIR__ . '/../views/layout.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $email    = $_POST['email'];
            $password = $_POST['password'];

            $this->userModel->create($username, $email, $password);
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $this->render('auth/register');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                header('Location: index.php?controller=student&action=index');
                exit;
            }

            $this->render('auth/login', ['error' => 'Invalid credentials']);
            return;
        }

        $this->render('auth/login');
    }

    public function logout()
    {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}