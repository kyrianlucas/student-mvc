<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private $pdo;
    private $studentModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->studentModel = new Student($pdo);
        $this->requireLogin();
    }

    private function requireLogin()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    private function render($view, $data = [])
    {
        $data['view'] = $view;
        extract($data);
        require __DIR__ . '/../views/layout.php';
    }

    public function index()
    {
        $students = $this->studentModel->all();
        $this->render('students/index', ['students' => $students]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name      = $_POST['student_name'];
            $studentId = $_POST['student_id'];
            $email     = $_POST['email'];

            $this->studentModel->create($name, $studentId, $email);
            header('Location: index.php?controller=student&action=index');
            exit;
        }

        $this->render('students/create');
    }

    public function delete()
    {
        if (!empty($_GET['id'])) {
            $this->studentModel->delete($_GET['id']);
        }

        header('Location: index.php?controller=student&action=index');
        exit;
    }
}