<?php
// Security & DB Connection
require_once 'db.php';
// We need check_auth, make sure it's defined in db.php
check_auth('Admin');

// Validation
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: manage_teachers.php?error=invalid_id");
    exit;
}
$teacher_id = $_GET['id'];

// Database Deletion (using transaction)
try {
    $pdo->beginTransaction();

    // 1. Get the associated UserID
    $stmt_get_user = $pdo->prepare("SELECT UserID FROM Teachers WHERE TeacherID = ?");
    $stmt_get_user->execute([$teacher_id]);
    $user_id = $stmt_get_user->fetchColumn();

    if ($user_id) {
        // 2. Update Courses: Set TeacherID to NULL for courses taught by this teacher
        // (to avoid foreign key constraint issues before deleting the teacher)
        $stmt_update_courses = $pdo->prepare("UPDATE Courses SET TeacherID = NULL WHERE TeacherID = ?");
        $stmt_update_courses->execute([$teacher_id]);

        // 3. Delete from Teachers table
        $stmt_teacher = $pdo->prepare("DELETE FROM Teachers WHERE TeacherID = ?");
        $stmt_teacher->execute([$teacher_id]);

        // 4. Delete from Users table
        $stmt_user = $pdo->prepare("DELETE FROM Users WHERE UserID = ?");
        $stmt_user->execute([$user_id]);

    } else {
        // Handle inconsistency: Teacher record exists but no User record
        $stmt_teacher_only = $pdo->prepare("DELETE FROM Teachers WHERE TeacherID = ?");
        $stmt_teacher_only->execute([$teacher_id]);
        error_log("Attempted to delete teacher ID {$teacher_id} but no corresponding UserID found.");
    }


    // Commit changes
    $pdo->commit();

    // Redirect on success
    header("Location: manage_teachers.php?success=teacher_deleted");
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error deleting teacher: " . $e->getMessage()); // Log the error
    header("Location: manage_teachers.php?error=delete_failed");
    exit;
}
?>