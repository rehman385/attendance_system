<?php
// Security: Include DB connection and authentication functions.
// db.php is assumed to start the session and define check_auth.
require_once 'db.php';
check_auth('Teacher'); // Ensure check_auth is available via db.php

// 1. Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect or die if not a POST request
    // Add ScheduleID back to redirect if available, helps user retry
    $schedule_id_param = isset($_POST['schedule_id']) ? '&schedule_id=' . $_POST['schedule_id'] : '';
    header("Location: teacher_dashboard.php?error=invalid_request" . $schedule_id_param);
    exit;
}

// Check if essential data is present and the status is an array and not empty
if (!isset($_POST['course_id'], $_POST['attendance_date'], $_POST['status'])
    || !is_array($_POST['status'])
    || empty($_POST['status']))
{
    // Redirect if essential data is missing
    $schedule_id_param = isset($_POST['schedule_id']) ? '&schedule_id=' . $_POST['schedule_id'] : '';
    header("Location: teacher_dashboard.php?error=missing_data" . $schedule_id_param);
    exit;
}

// 2. Get Data
$course_id = $_POST['course_id'];
$attendance_date = $_POST['attendance_date'];
$statuses = $_POST['status']; // This is an array [student_id => status]
$schedule_id = $_POST['schedule_id'] ?? null; // Get ScheduleID for potential error redirects

// 3. Database Logic (INSERT ... ON DUPLICATE KEY UPDATE)
try {
    // Initialize arrays for building the query
    $placeholders = [];
    $values_to_bind = [];

    // Base SQL statement
    $sql = "INSERT INTO AttendanceRecords (StudentID, CourseID, AttendanceDate, Status) VALUES ";

    // Loop through the submitted statuses to build the query parts
    foreach ($statuses as $student_id => $status) {
        // Basic validation for student_id (should be integer) and status (should be Present/Absent/Leave)
        if (!filter_var($student_id, FILTER_VALIDATE_INT) || !in_array($status, ['Present', 'Absent', 'Leave'])) {
           // Skip invalid data, or handle error more robustly if needed
           continue;
        }

        // Add a placeholder group for each student record
        $placeholders[] = "(?, ?, ?, ?)";

        // Add the actual values to the binding array
        $values_to_bind[] = $student_id;
        $values_to_bind[] = $course_id;
        $values_to_bind[] = $attendance_date;
        $values_to_bind[] = $status;
    }

    // Check if there's anything to actually insert/update
    if (empty($placeholders)) {
         header("Location: teacher_dashboard.php?error=no_valid_data");
         exit;
    }

    // Combine the SQL parts into one query
    $sql .= implode(', ', $placeholders);
    $sql .= " ON DUPLICATE KEY UPDATE Status = VALUES(Status)";

    // Prepare and execute the single, efficient query
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values_to_bind);

    // 4. Redirect on Success
    header("Location: teacher_dashboard.php?success=attendance_saved");
    exit;

} catch (PDOException $e) {
    // On database error, log the error (important for debugging) and redirect
    error_log("Attendance save error: " . $e->getMessage()); // Log error to server logs

    // Redirect back to the specific attendance page with an error
    $schedule_id_param = $schedule_id ? '&schedule_id=' . $schedule_id : '';
    header("Location: attendance_take.php?error=database_error" . $schedule_id_param);
    exit;
}
?>