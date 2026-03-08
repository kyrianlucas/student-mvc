<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student App</title>
</head>
<body>

<nav>
    <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="index.php?controller=student&action=index">Students</a> |
        <a href="index.php?controller=student&action=create">Add Student</a> |
        <a href="index.php?controller=auth&action=logout">Logout</a>
    <?php else: ?>
        <a href="index.php?controller=auth&action=login">Login</a> |
        <a href="index.php?controller=auth&action=register">Register</a>
    <?php endif; ?>
</nav>

<hr>

<?php
$viewFile = __DIR__ . '/' . $view . '.php';
include $viewFile;
?>

</body>
</html>