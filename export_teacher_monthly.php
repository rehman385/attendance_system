<?php
// STEP 1: Includes and Security
require_once 'db.php';
check_auth('Teacher');

// 2. Get the logged-in Teacher's ID
$stmt_teacher = $pdo->prepare("SELECT TeacherID FROM Teachers WHERE UserID = ?");
$stmt_teacher->execute([$_SESSION['user_id']]);
$teacher_id = $stmt_teacher->fetchColumn();

if (!$teacher_id) {
    die("Error: Could not identify teacher profile.");
}

// --- Report Date Logic ---
$current_year = date('Y');
$current_month = date('m');

// Get selected month/year from URL, or use current
$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT) ?? $current_year;
$month = filter_input(INPUT_GET, 'month', FILTER_VALIDATE_INT) ?? $current_month;

// Validate month/year bounds (basic check)
if ($year < 2024 || $year > 2050 || $month < 1 || $month > 12) {
    $year = $current_year;
    $month = $current_month;
}

// Set start and end dates for the month
$date_start = date("$year-$month-01");
$date_end = date("Y-m-t", strtotime($date_start));
$num_days = date('t', strtotime($date_start)); // Number of days in the month

// Fetch courses taught by this teacher (needed for WHERE clause)
$courses_stmt = $pdo->prepare("SELECT CourseID FROM Courses WHERE TeacherID = ?");
$courses_stmt->execute([$teacher_id]);
$teacher_course_ids = $courses_stmt->fetchAll(PDO::FETCH_COLUMN);

if (empty($teacher_course_ids)) {
    die("No courses assigned to generate a report.");
}

// --- Dynamic Named Placeholder Generation (The Fix) ---
$course_placeholders = [];
$course_bind_params = [];
$i = 0;

foreach ($teacher_course_ids as $course_id) {
    $placeholder_name = ':course_' . $i;
    $course_placeholders[] = $placeholder_name;
    $course_bind_params[$placeholder_name] = $course_id;
    $i++;
}

$course_in_clause = implode(',', $course_placeholders);
// --- End Fix ---


// --- Build Dynamic SQL Query for Pivot Table ---

$query_parts = [];

// Build the dynamic columns for each day of the month
for ($d = 1; $d <= $num_days; $d++) {
    $date_col = date("Y-m-d", strtotime("$year-$month-$d"));
    $query_parts[] = "MAX(CASE WHEN AR.AttendanceDate = '$date_col' THEN AR.Status ELSE '' END) AS 'Day_$d'";
}

$dynamic_query = implode(', ', $query_parts);

// Build the final query, using ONLY named placeholders
$full_query = "
    SELECT
        S.RegistrationNo,
        S.FullName,
        C.CourseID,
        C.CourseName,
        SUM(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) AS TotalPresent,
        COUNT(AR.AttendanceID) AS TotalClasses,
        ROUND( (SUM(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) / COUNT(AR.AttendanceID)) * 100, 1) AS Percentage,
        {$dynamic_query}
    FROM Students AS S
    LEFT JOIN AttendanceRecords AS AR 
        ON S.StudentID = AR.StudentID
    LEFT JOIN Courses AS C
        ON AR.CourseID = C.CourseID
    WHERE 
        AR.AttendanceDate >= :start_date AND AR.AttendanceDate <= :end_date
        AND C.CourseID IN ({$course_in_clause})
    GROUP BY S.RegistrationNo, S.FullName, C.CourseID, C.CourseName
    ORDER BY C.CourseID, S.RegistrationNo
";

// Prepare binding for the dynamic query
$stmt = $pdo->prepare($full_query);

// Combine all named parameters into a single array for binding
$bind_values = array_merge(
    [
        ':start_date' => $date_start, 
        ':end_date' => $date_end
    ], 
    $course_bind_params // Contains :course_0, :course_1, etc.
);

// Execute the query
$stmt->execute($bind_values); 
$monthly_report = $stmt->fetchAll(PDO::FETCH_ASSOC);


// --- Generate CSV Output ---

// Define filename
$filename = "Monthly_Attendance_{$year}_{$month}_Teacher_{$_SESSION['username']}.csv";

// Set Headers to trigger download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Open output stream
$output = fopen('php://output', 'w');

// --- Write Custom Header Block ---
fputcsv($output, ['Sindh Agriculture University']);
fputcsv($output, ['Faculty:', 'Information Technology Centre (ITC)']);
fputcsv($output, ['Department:', 'Computer Science (CS) - Year First']);
fputcsv($output, ['Report Month:', date('F Y', strtotime($date_start))]);
fputcsv($output, ['Teacher:', $_SESSION['username']]);
fputcsv($output, ['Date Generated:', date('Y-m-d H:i:s')]);
fputcsv($output, []); // Blank row for spacing
fputcsv($output, ['--- MONTHLY ATTENDANCE PIVOT REPORT ---']);
fputcsv($output, []); 
// --- End Custom Header ---

// Define the two main header rows
$main_header_row_1 = ['Course ID', 'Course Name', 'Reg. No', 'Student Name', 'Total Present', 'Total Classes', 'Percentage'];

// Create the dynamic date headers
for ($d = 1; $d <= $num_days; $d++) {
    $main_header_row_1[] = date("Y-m-d", strtotime("$year-$month-$d")); // Use full date string for clarity in export
}

// Write the main header structure
fputcsv($output, $main_header_row_1); 

// Write Data Rows
foreach ($monthly_report as $row) {
    $data_row = [
        $row['CourseID'],
        $row['CourseName'],
        $row['RegistrationNo'],
        $row['FullName'],
        $row['TotalPresent'],
        $row['TotalClasses'],
        $row['Percentage'] . '%',
    ];

    // Add the daily status columns
    for ($i = 1; $i <= $num_days; $i++) {
        $status = $row["Day_$i"];
        // Convert status to P/A/L for concise sheet viewing
        switch ($status) {
            case 'Present': $display = 'P'; break;
            case 'Absent': $display = 'A'; break;
            case 'Leave': $display = 'L'; break;
            default: $display = ''; break;
        }
        $data_row[] = $display;
    }
    fputcsv($output, $data_row);
}

// Close output stream
fclose($output);
exit;