<?php
// Security: Include DB connection and authentication functions.
require_once 'db.php'; // Includes session_start(), $pdo, and check_auth()

// Run the security check (function is defined in db.php)
check_auth('Admin');

// Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: student_add.php?error=invalid_request");
    exit;
}

// Check required fields for *adding*
if (empty($_POST['FullName']) || empty($_POST['RegistrationNo']) || empty($_POST['Password'])) {
    header("Location: student_add.php?error=missing_fields");
    exit;
}

// Data Preparation
$full_name = trim($_POST['FullName']);
$reg_no = trim($_POST['RegistrationNo']);
$password = $_POST['Password'];

// Auto-generate username and email
$username_base = strtolower(str_replace('-', '', $reg_no)); // e.g., "2k24cs68"
$username = $username_base;
$email = $username_base . '@sau.edu.pk'; // e.g., "2k24cs68@sau.edu.pk"

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Database Transaction for INSERTING
try {
    $pdo->beginTransaction();

    // 1. Insert into Users table
    $stmt1 = $pdo->prepare(
        "INSERT INTO Users (Username, Email, PasswordHash, Role) VALUES (?, ?, ?, 'Student')"
    );
    $stmt1->execute([$username, $email, $password_hash]);

    // 2. Get the new UserID created by the INSERT
    $user_id = $pdo->lastInsertId();

    // 3. Insert into Students table
    $stmt2 = $pdo->prepare(
        "INSERT INTO Students (UserID, RegistrationNo, FullName) VALUES (?, ?, ?)"
    );
    $stmt2->execute([$user_id, $reg_no, $full_name]);

    // If both INSERT queries succeed, commit the transaction
    $pdo->commit();

    // Redirect on success to the student list
    header("Location: manage_students.php?success=student_added");
    exit;

} catch (PDOException $e) {
    // If any query fails, roll back the transaction
    $pdo->rollBack();

    // Check for duplicate entry error (unique constraint violation)
    if ($e->getCode() == '23000') { // Use getCode() which returns the SQLSTATE
        // Redirect back to the add form with duplicate error
        header("Location: student_add.php?error=duplicate");
    } else {
        // Log the detailed error for the admin (don't show to user)
        error_log("Error adding student: " . $e->getMessage());
        // Redirect back to the add form with generic DB error
        header("Location: student_add.php?error=dberror");
    }
    exit;
}
?>