<?php
// Security & DB Connection
require_once 'db.php';
check_auth('Admin');

// Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_courses.php"); exit;
}

if (empty($_POST['CourseID']) || empty($_POST['CourseName']) || empty($_POST['CreditHours'])) {
    // Note: TeacherID can be empty ('') for "Not Assigned"
     header("Location: edit_course.php?id=" . urlencode($_POST['CourseID'] ?? '') . "&error=missingfields");
    exit;
}

// Data Prep
$course_id = trim($_POST['CourseID']);
$course_name = trim($_POST['CourseName']);
$credit_hours = trim($_POST['CreditHours']);
// Handle TeacherID: If empty string '', convert to NULL for the database
$teacher_id = !empty($_POST['TeacherID']) ? $_POST['TeacherID'] : NULL;


// Database Update
try {
    $stmt = $pdo->prepare("
        UPDATE Courses
        SET CourseName = ?, CreditHours = ?, TeacherID = ?
        WHERE CourseID = ?
    ");
    $stmt->execute([$course_name, $credit_hours, $teacher_id, $course_id]);

    // Redirect on success
    header("Location: manage_courses.php?success=course_updated");
    exit;

} catch (PDOException $e) {
    error_log("Error updating course: " . $e->getMessage());
    // Redirect back to edit form with error
    header("Location: edit_course.php?id=" . urlencode($course_id) . "&error=dberror");
    exit;
}
?>