<?php
// Security & DB Connection
require_once 'db.php';
check_auth('Admin');

// Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_timetable.php"); exit;
}

if (empty($_POST['CourseID']) || empty($_POST['DayOfWeek']) || empty($_POST['StartTime']) || empty($_POST['EndTime'])) {
    header("Location: add_schedule_slot.php?error=missingfields"); exit;
}

// Data Prep
$course_id = $_POST['CourseID'];
$day_of_week = $_POST['DayOfWeek'];
$start_time = $_POST['StartTime'];
$end_time = $_POST['EndTime'];
$location = $_POST['Location'] ?? NULL;

// Basic time validation
if (strtotime($start_time) >= strtotime($end_time)) {
    header("Location: add_schedule_slot.php?error=time_invalid"); exit;
}

// Database Insert
try {
    $stmt = $pdo->prepare("
        INSERT INTO Timetable (CourseID, DayOfWeek, StartTime, EndTime, Location)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$course_id, $day_of_week, $start_time, $end_time, $location]);

    // Redirect on success
    header("Location: manage_timetable.php?success=slot_added");
    exit;

} catch (PDOException $e) {
    error_log("Error adding schedule slot: " . $e->getMessage());
    header("Location: add_schedule_slot.php?error=dberror");
    exit;
}
?>