<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'student') {
            header('Location: student_dashboard.php');
        } else {
            header('Location: expert_dashboard.php');
        }
        exit();
    } else {
        header('Location: index.html?error=invalid_credentials');
        exit();
    }
}

header('Location: index.html');
exit();
?>
