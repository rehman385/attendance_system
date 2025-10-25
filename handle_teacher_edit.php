<?php
// Security & DB Connection
require_once 'db.php'; // Includes session_start(), $pdo, and check_auth()

// Run the security check (function is defined in db.php)
check_auth('Admin');

// Validation: Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_teachers.php"); exit;
}

// Validation: Ensure TeacherID is provided and is an integer
$teacher_id = filter_input(INPUT_POST, 'TeacherID', FILTER_VALIDATE_INT);
if (!$teacher_id) {
    // If ID is missing or invalid from the hidden field, redirect to the list
    header("Location: manage_teachers.php?error=invalid_id_on_edit"); exit;
}

// Validation: Check other required fields
if (empty($_POST['FullName']) || empty($_POST['Username']) || empty($_POST['Email'])) {
    // Redirect back to the edit form with an error
    header("Location: edit_teacher.php?id=" . $teacher_id . "&error=missingfields");
    exit;
}

// Data Preparation: Get data from the form
$full_name = trim($_POST['FullName']);
$username = trim($_POST['Username']);
$email = trim($_POST['Email']);
$new_password = $_POST['Password']; // Optional new password

// Database Update (using transaction)
try {
    $pdo->beginTransaction(); // Start transaction

    // 1. Get the associated UserID from the Teachers table
    $stmt_get_user = $pdo->prepare("SELECT UserID FROM Teachers WHERE TeacherID = ?");
    $stmt_get_user->execute([$teacher_id]);
    $user_id = $stmt_get_user->fetchColumn();

    // If no UserID found for this TeacherID, something is wrong
    if (!$user_id) {
        throw new Exception("Teacher UserID not found for TeacherID: " . $teacher_id);
    }

    // 2. Update the Teachers table
    $stmt_teacher = $pdo->prepare("UPDATE Teachers SET FullName = ? WHERE TeacherID = ?");
    $stmt_teacher->execute([$full_name, $teacher_id]);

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

    // Redirect back to the teacher list page on success
    header("Location: manage_teachers.php?success=teacher_updated");
    exit;

} catch (PDOException $e) {
    // If a database error occurs, roll back changes
    $pdo->rollBack();
    $error_param = 'dberror';
    // Check if it was a duplicate entry error
    if ($e->getCode() == '23000') {
        $error_param = 'duplicate';
    } else {
        // Log the detailed error
        error_log("Error updating teacher (PDO): " . $e->getMessage());
    }
    // Redirect back to the edit form with an error message
    header("Location: edit_teacher.php?id=" . $teacher_id . "&error=" . $error_param);
    exit;
} catch (Exception $e) {
    // Catch other general errors
    $pdo->rollBack();
    error_log("Error updating teacher (General): " . $e->getMessage());
    // Redirect back to the edit form with a general error message
    header("Location: edit_teacher.php?id=" . $teacher_id . "&error=general");
    exit;
}
?>