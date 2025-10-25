<?php
// Security & DB Connection
require_once 'db.php';
check_auth('Admin');

// Validation: Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_timetable.php"); exit;
}

// 1. Validation: Ensure ID is present and valid
$schedule_id = filter_input(INPUT_POST, 'ScheduleID', FILTER_VALIDATE_INT);
if (!$schedule_id) {
    header("Location: manage_timetable.php?error=invalid_id"); exit;
}

// 2. Check required fields
if (empty($_POST['CourseID']) || empty($_POST['DayOfWeek']) || empty($_POST['StartTime']) || empty($_POST['EndTime'])) {
    header("Location: edit_schedule_slot.php?id=" . $schedule_id . "&error=missingfields"); exit;
}

// Data Prep
$course_id = $_POST['CourseID'];
$day_of_week = $_POST['DayOfWeek'];
$start_time = $_POST['StartTime'];
$end_time = $_POST['EndTime'];
$location = $_POST['Location'] ?? NULL;

// 3. Basic time validation (End Time must be after Start Time)
if (strtotime($start_time) >= strtotime($end_time)) {
    header("Location: edit_schedule_slot.php?id=" . $schedule_id . "&error=time_invalid"); exit;
}

// Database Update
try {
    $stmt = $pdo->prepare("
        UPDATE Timetable 
        SET CourseID = ?, DayOfWeek = ?, StartTime = ?, EndTime = ?, Location = ?
        WHERE ScheduleID = ?
    ");
    $stmt->execute([$course_id, $day_of_week, $start_time, $end_time, $location, $schedule_id]);

    // Redirect on success
    header("Location: manage_timetable.php?success=slot_updated");
    exit;

} catch (PDOException $e) {
    error_log("Error updating schedule slot: " . $e->getMessage());
    header("Location: edit_schedule_slot.php?id=" . $schedule_id . "&error=dberror");
    exit;
}