<?php
// Security & DB Connection
require_once 'db.php';
check_auth('Admin');

// Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_courses.php"); exit;
}

if (empty($_POST['CourseID']) || empty($_POST['CourseName']) || empty($_POST['CreditHours'])) {
    header("Location: add_course.php?error=missingfields"); exit;
}

// Data Prep
$course_id = trim(strtoupper($_POST['CourseID'])); // Standardize CourseID (optional)
$course_name = trim($_POST['CourseName']);
$credit_hours = trim($_POST['CreditHours']);

// Database Insert
try {
    $stmt = $pdo->prepare("
        INSERT INTO Courses (CourseID, CourseName, CreditHours, TeacherID)
        VALUES (?, ?, ?, NULL) -- TeacherID is NULL initially
    ");
    $stmt->execute([$course_id, $course_name, $credit_hours]);

    // Redirect on success
    header("Location: manage_courses.php?success=course_added");
    exit;

} catch (PDOException $e) {
    $error_param = 'dberror';
    if ($e->getCode() == '23000') { // Check for duplicate CourseID
        $error_param = 'duplicate';
    } else {
        error_log("Error adding course: " . $e->getMessage());
    }
    // Redirect back to add form with error
    header("Location: add_course.php?error=" . $error_param);
    exit;
}
?>