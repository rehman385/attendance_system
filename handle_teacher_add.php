<?php
// Security: Include DB connection and authentication functions.
require_once 'db.php'; // Includes session_start(), $pdo, and check_auth()

// Run the security check (function is defined in db.php)
check_auth('Admin');

// Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Not a POST request
    header("Location: add_teacher.php?error=invalid_request");
    exit;
}

// Check required fields for *adding*
if (empty($_POST['FullName']) || empty($_POST['Username']) || empty($_POST['Email']) || empty($_POST['Password'])) {
    // Redirect back to the add form with error
    header("Location: add_teacher.php?error=missing_fields");
    exit;
}

// Data Preparation
$full_name = trim($_POST['FullName']);
$username = trim($_POST['Username']);
$email = trim($_POST['Email']);
$password = $_POST['Password'];

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Database Transaction for INSERTING
try {
    $pdo->beginTransaction();

    // 1. Insert into Users table (Role is 'Teacher')
    $stmt1 = $pdo->prepare(
        "INSERT INTO Users (Username, Email, PasswordHash, Role) VALUES (?, ?, ?, 'Teacher')"
    );
    $stmt1->execute([$username, $email, $password_hash]);

    // 2. Get the new UserID created by the INSERT
    $user_id = $pdo->lastInsertId();

    // 3. Insert into Teachers table
    $stmt2 = $pdo->prepare(
        "INSERT INTO Teachers (UserID, FullName) VALUES (?, ?)"
    );
    $stmt2->execute([$user_id, $full_name]);

    // If both INSERT queries succeed, commit the transaction
    $pdo->commit();

    // Redirect on success to the teacher list
    header("Location: manage_teachers.php?success=teacher_added");
    exit;

} catch (PDOException $e) {
    // If any query fails, roll back the transaction
    $pdo->rollBack();

    // Check for duplicate entry error (unique constraint violation)
    if ($e->getCode() == '23000') { // Use getCode() which returns the SQLSTATE
        // Redirect back to the add form with duplicate error
        header("Location: add_teacher.php?error=duplicate");
    } else {
        // Log the detailed error for the admin (don't show to user)
        error_log("Error adding teacher: " . $e->getMessage());
        // Redirect back to the add form with generic DB error
        header("Location: add_teacher.php?error=dberror");
    }
    exit;
}
?>