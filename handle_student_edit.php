<?php
// Security & DB Connection
require_once 'db.php'; // Includes session_start(), $pdo, and check_auth()

// Run the security check (function is defined in db.php)
check_auth('Admin');

// Validation: Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_students.php"); exit;
}

// Validation: Ensure StudentID is provided and is an integer
$student_id = filter_input(INPUT_POST, 'StudentID', FILTER_VALIDATE_INT);
if (!$student_id) {
    // If ID is missing or invalid from the hidden field, redirect to the list
    header("Location: manage_students.php?error=invalid_id_on_edit"); exit;
}

// Validation: Check other required fields
if (empty($_POST['FullName']) || empty($_POST['RegistrationNo']) || empty($_POST['Username']) || empty($_POST['Email'])) {
    // Redirect back to the edit form with an error
    header("Location: edit_student.php?id=" . $student_id . "&error=missingfields");
    exit;
}

// Data Preparation: Get data from the form
$full_name = trim($_POST['FullName']);
$reg_no = trim($_POST['RegistrationNo']);
$username = trim($_POST['Username']);
$email = trim($_POST['Email']);
$new_password = $_POST['Password']; // This might be empty if not changing

// Database Update (using transaction for safety)
try {
    $pdo->beginTransaction(); // Start transaction

    // 1. Get the associated UserID from the Students table
    $stmt_get_user = $pdo->prepare("SELECT UserID FROM Students WHERE StudentID = ?");
    $stmt_get_user->execute([$student_id]);
    $user_id = $stmt_get_user->fetchColumn();

    // If no UserID found for this StudentID, something is wrong
    if (!$user_id) {
        throw new Exception("Student UserID not found for StudentID: " . $student_id);
    }

    // 2. Update the Students table
    $stmt_student = $pdo->prepare("UPDATE Students SET FullName = ?, RegistrationNo = ? WHERE StudentID = ?");
    $stmt_student->execute([$full_name, $reg_no, $student_id]);

    // 3. Update the Users table (Username and Email)
    $stmt_user = $pdo->prepare("UPDATE Users SET Username = ?, Email = ? WHERE UserID = ?");
    $stmt_user->execute([$username, $email, $user_id]);

    // 4. Update Password (Only if a new password was entered)
    if (!empty($new_password)) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt_pass = $pdo->prepare("UPDATE Users SET PasswordHash = ? WHERE UserID = ?");
        $stmt_pass->execute([$password_hash, $user_id]);
    }

    // If all updates were successful, commit the transaction
    $pdo->commit();

    // Redirect back to the student list page on success
    header("Location: manage_students.php?success=student_updated");
    exit;

} catch (PDOException $e) {
    // If a database error occurs, roll back changes
    $pdo->rollBack();
    $error_param = 'dberror';
    // Check if it was a duplicate entry error (e.g., username/email already exists)
    if ($e->getCode() == '23000') {
        $error_param = 'duplicate';
    } else {
        // Log the detailed error for the admin (optional but recommended)
        error_log("Error updating student (PDO): " . $e->getMessage());
    }
    // Redirect back to the edit form with an error message
    header("Location: edit_student.php?id=" . $student_id . "&error=" . $error_param);
    exit;
} catch (Exception $e) {
    // Catch other general errors (like UserID not found)
    $pdo->rollBack();
    error_log("Error updating student (General): " . $e->getMessage());
    // Redirect back to the edit form with a general error message
    header("Location: edit_student.php?id=" . $student_id . "&error=general");
    exit;
}
?>