<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isExpert() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'expert';
}

function isStudent() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.html');
        exit();
    }
}

function requireExpert() {
    requireLogin();
    if (!isExpert()) {
        header('Location: student_dashboard.php');
        exit();
    }
}

function requireStudent() {
    requireLogin();
    if (!isStudent()) {
        header('Location: expert_dashboard.php');
        exit();
    }
}
?>
