<?php
// Security & DB Connection
require_once 'db.php';
// IMPORTANT: This handler must be secured. Since it handles two roles, we check if the user is logged in first.
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=session_expired"); exit;
}

// Validation: Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . ($_SESSION['role'] == 'Student' ? 'student_dashboard.php' : 'teacher_dashboard.php')); exit;
}

// 1. Basic Validation and Authorization
$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$user_type = $_POST['user_type'] ?? '';

// Security check: Ensure the submitted user_id matches the user logged in
if (!$user_id || $user_id != $_SESSION['user_id']) {
    header("Location: logout.php"); exit; // Critical security failure
}

// Data Preparation
$full_name = trim($_POST['FullName'] ?? '');
$username = trim($_POST['Username'] ?? '');
$email = trim($_POST['Email'] ?? '');
$new_password = $_POST['NewPassword'] ?? '';
$confirm_password = $_POST['ConfirmPassword'] ?? '';

// Check required fields (Username, Email, FullName)
if (empty($username) || empty($email) || empty($full_name)) {
    $redirect_page = ($user_type == 'student') ? 'student_profile.php' : 'teacher_profile.php';
    header("Location: {$redirect_page}?error=missing_fields"); exit;
}

// Password Validation
if (!empty($new_password)) {
    if ($new_password !== $confirm_password) {
        $redirect_page = ($user_type == 'student') ? 'student_profile.php' : 'teacher_profile.php';
        header("Location: {$redirect_page}?error=password_mismatch"); exit;
    }
}

// Database Update (using transaction)
try {
    $pdo->beginTransaction();

    // 1. Update the generic Users table
    $stmt_user = $pdo->prepare("UPDATE Users SET Username = ?, Email = ? WHERE UserID = ?");
    $stmt_user->execute([$username, $email, $user_id]);

    // 2. Update the specific profile table (Students or Teachers)
    if ($user_type == 'student') {
        $stmt_profile = $pdo->prepare("UPDATE Students SET FullName = ? WHERE UserID = ?");
        $stmt_profile->execute([$full_name, $user_id]);
    } elseif ($user_type == 'teacher') {
        $stmt_profile = $pdo->prepare("UPDATE Teachers SET FullName = ? WHERE UserID = ?");
        $stmt_profile->execute([$full_name, $user_id]);
    }

    // 3. Update Password (if changed)
    if (!empty($new_password)) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt_pass = $pdo->prepare("UPDATE Users SET PasswordHash = ? WHERE UserID = ?");
        $stmt_pass->execute([$password_hash, $user_id]);
    }

    $pdo->commit();

    // Re-set session variables just in case username changed
    $_SESSION['username'] = $username;
    
    // Redirect on success
    $redirect_page = ($user_type == 'student') ? 'student_profile.php' : 'teacher_profile.php';
    header("Location: {$redirect_page}?success=profile_updated");
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    $error_param = 'dberror';
    if ($e->getCode() == '23000') {
        $error_param = 'Username/Email already in use';
    } else {
        error_log("Profile Update Error: " . $e->getMessage());
    }
    // Redirect back to profile page with error
    $redirect_page = ($user_type == 'student') ? 'student_profile.php' : 'teacher_profile.php';
    header("Location: {$redirect_page}?error=" . urlencode($error_param));
    exit;
}