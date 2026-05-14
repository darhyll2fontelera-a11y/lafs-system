<?php
// =============================================
// auth_check.php - Include this on every page
// =============================================

session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['student_number'])) {
    header("Location: index.php");
    exit();
}

// Helper: check if current user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Helper: check if current user is student
function isStudent() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
}

// Helper: die with error if not admin
function requireAdmin() {
    if (!isAdmin()) {
        die("<div style='font-family:Arial;text-align:center;margin-top:100px;'>
            <h2 style='color:maroon;'>⛔ Access Denied</h2>
            <p>You do not have permission to access this page.</p>
            <a href='dashboard.php' style='color:maroon;'>← Back to Dashboard</a>
        </div>");
    }
}
?>
