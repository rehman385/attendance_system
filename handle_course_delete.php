<?php
// Security & DB Connection
require_once 'db.php';
check_auth('Admin');

// Validation
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_courses.php?error=invalid_id");
    exit;
}
$course_id = $_GET['id'];

// Database Deletion (using transaction for safety)
try {
    $pdo->beginTransaction();

    // 1. Delete dependent records first (optional if CASCADE is set, but safer to be explicit)
    // Deleting TimeTable and AttendanceRecords entries related to this course
    $stmt1 = $pdo->prepare("DELETE FROM Timetable WHERE CourseID = ?");
    $stmt1->execute([$course_id]);

    $stmt2 = $pdo->prepare("DELETE FROM AttendanceRecords WHERE CourseID = ?");
    $stmt2->execute([$course_id]);

    // 2. Delete the Course itself
    $stmt_course = $pdo->prepare("DELETE FROM Courses WHERE CourseID = ?");
    $stmt_course->execute([$course_id]);

    // Commit changes
    $pdo->commit();

    // Redirect on success
    header("Location: manage_courses.php?success=course_deleted");
    exit;

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error deleting course: " . $e->getMessage());
    header("Location: manage_courses.php?error=delete_failed");
    exit;
}
?>