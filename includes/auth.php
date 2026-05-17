<?php
session_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_recruiter() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'recruiter';
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

function require_recruiter() {
    if (!is_recruiter() && !is_admin()) {
        header("Location: dashboard.php");
        exit();
    }
}

function require_admin() {
    if (!is_admin()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>
