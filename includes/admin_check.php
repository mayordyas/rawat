<?php
/**
 * Admin Middleware
 * Include this file at the top of admin-only pages to protect them
 */

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php?error=not_logged_in');
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../pages/pasien.php?error=unauthorized');
    exit;
}
