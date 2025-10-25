<?php
// Security & DB Connection
require_once 'db.php';
check_auth('Admin');

// Validation: Ensure ID is present and valid
$schedule_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$schedule_id) {
    header("Location: manage_timetable.php?error=invalid_id"); exit;
}

// Database Deletion
try {
    // Note: Deleting a timetable slot does NOT affect AttendanceRecords, 
    // as attendance records are linked to a CourseID and a Date, not the specific slot.
    
    $stmt = $pdo->prepare("DELETE FROM Timetable WHERE ScheduleID = ?");
    $stmt->execute([$schedule_id]);

    // Redirect on success
    header("Location: manage_timetable.php?success=slot_deleted");
    exit;

} catch (PDOException $e) {
    error_log("Error deleting schedule slot: " . $e->getMessage());
    header("Location: manage_timetable.php?error=delete_failed");
    exit;
}