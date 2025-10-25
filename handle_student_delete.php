<?php
// Security & DB Connection
require_once 'db.php';
// We need check_auth, make sure it's defined in db.php
check_auth('Admin');

// Validation
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: manage_students.php?error=invalid_id");
    exit;
}
$student_id = $_GET['id'];

// Database Deletion (using transaction)
// We need to delete from Students and Users tables
try {
    $pdo->beginTransaction();

    // 1. Get the associated UserID before deleting the student record
    $stmt_get_user = $pdo->prepare("SELECT UserID FROM Students WHERE StudentID = ?");
    $stmt_get_user->execute([$student_id]);
    $user_id = $stmt_get_user->fetchColumn();

    if ($user_id) {
        // 2. Delete from Students table (relies on UserID from step 1)
        // If ON DELETE CASCADE is set on fk_student_user, this step might be redundant
        // but it's safer to include it explicitly.
        $stmt_student = $pdo->prepare("DELETE FROM Students WHERE StudentID = ?");
        $stmt_student->execute([$student_id]);

        // 3. Delete from Users table
        $stmt_user = $pdo->prepare("DELETE FROM Users WHERE UserID = ?");
        $stmt_user->execute([$user_id]);

        // Note: AttendanceRecords for this student will be deleted automatically
        // if the fk_att_student constraint has ON DELETE CASCADE (which it does in our schema).

    } else {
        // Handle case where student ID exists but no matching user ID found (data inconsistency)
        // Optionally try deleting only from Students if that's desired
        $stmt_student_only = $pdo->prepare("DELETE FROM Students WHERE StudentID = ?");
        $stmt_student_only->execute([$student_id]);
        // Log this inconsistency
        error_log("Attempted to delete student ID {$student_id} but no corresponding UserID found.");

    }


    // Commit changes
    $pdo->commit();

    // Redirect on success
    header("Location: manage_students.php?success=student_deleted");
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error deleting student: " . $e->getMessage()); // Log the error
    header("Location: manage_students.php?error=delete_failed");
    exit;
}
?>