<?php
// STEP 1: Includes and Security
require_once 'db.php';
// We need check_auth, make sure it's defined in db.php
check_auth('Teacher');

// STEP 2: Get Course ID and Validate
if (!isset($_GET['course_id'])) {
    die("Error: Course ID is missing.");
}
$course_id = $_GET['course_id'];

// STEP 3: Fetch Course Name (for filename and header)
$stmt_course = $pdo->prepare("SELECT CourseName FROM Courses WHERE CourseID = ?");
$stmt_course->execute([$course_id]);
$course_name = $stmt_course->fetchColumn();
if (!$course_name) {
    die("Error: Invalid Course ID.");
}
$safe_course_name = preg_replace('/[^a-zA-Z0-9_-]/', '_', $course_name);

// STEP 4: Fetch All Students
$stmt_students = $pdo->query("SELECT StudentID, RegistrationNo, FullName FROM Students ORDER BY RegistrationNo");
$students = $stmt_students->fetchAll(PDO::FETCH_ASSOC);
$student_lookup = [];
foreach ($students as $student) {
    $student_lookup[$student['StudentID']] = $student;
}

// STEP 5: Fetch All Unique Attendance Dates for this Course
$stmt_dates = $pdo->prepare("
    SELECT DISTINCT AttendanceDate
    FROM AttendanceRecords
    WHERE CourseID = ?
    ORDER BY AttendanceDate
");
$stmt_dates->execute([$course_id]);
$dates = $stmt_dates->fetchAll(PDO::FETCH_COLUMN, 0);

// STEP 6: Fetch All Attendance Records for this Course
$stmt_records = $pdo->prepare("
    SELECT StudentID, AttendanceDate, Status
    FROM AttendanceRecords
    WHERE CourseID = ?
");
$stmt_records->execute([$course_id]);
$records = $stmt_records->fetchAll(PDO::FETCH_ASSOC);

// Organize records into a lookup array: $attendance[student_id][date] = status
$attendance = [];
foreach ($records as $record) {
    $attendance[$record['StudentID']][$record['AttendanceDate']] = $record['Status'];
}

// STEP 7: Generate CSV Output

// Define filename
$filename = "Attendance_" . $safe_course_name . "_" . $course_id . "_" . date('Y-m-d') . ".csv";

// Set Headers to trigger download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Open output stream
$output = fopen('php://output', 'w');

// --- NEW: Write Header Information ---
fputcsv($output, ['Sindh Agriculture University']); // University Name
fputcsv($output, ['Faculty:', 'Information Technology Centre (ITC)']); // Faculty
fputcsv($output, ['Department:', 'Computer Science (CS) - Year First']); // Department/Year
fputcsv($output, ['Course:', $course_id . ' - ' . $course_name]); // Course Details
fputcsv($output, ['Date Generated:', date('Y-m-d H:i:s')]); // Generation Date/Time
fputcsv($output, []); // Add a blank row for spacing
// --- END NEW HEADER ---

// Write Main Data Header Row
$header_row = ['RegistrationNo', 'FullName'];
foreach ($dates as $date) {
    $header_row[] = $date; // Add each date as a column header
}
fputcsv($output, $header_row);

// Write Data Rows
foreach ($students as $student) {
    $student_id = $student['StudentID'];
    $row = [
        $student['RegistrationNo'],
        $student['FullName']
    ];
    // Loop through all unique dates
    foreach ($dates as $date) {
        // Find the status for this student on this date, default to empty if not found
        $status = $attendance[$student_id][$date] ?? ''; // Use P, A, L or empty
        // Optionally shorten Status for better sheet view
        switch ($status) {
            case 'Present': $display_status = 'P'; break;
            case 'Absent': $display_status = 'A'; break;
            case 'Leave': $display_status = 'L'; break;
            default: $display_status = ''; break;
        }
        $row[] = $display_status;
    }
    fputcsv($output, $row);
}

// Close output stream
fclose($output);
exit;

?>