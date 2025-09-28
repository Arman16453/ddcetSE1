<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $role]);

        session_start();
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['name'] = $name;
        $_SESSION['role'] = $role;

        if ($role === 'student') {
            header('Location: student_dashboard.php');
        } else {
            header('Location: expert_dashboard.php');
        }
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate email
            header('Location: index.html?error=email_exists');
        } else {
            header('Location: index.html?error=registration_failed');
        }
        exit();
    }
}

header('Location: index.html');
exit();
?>
