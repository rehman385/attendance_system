<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Teacher');

// 2. Get the logged-in Teacher's ID
$stmt_teacher = $pdo->prepare("SELECT TeacherID FROM Teachers WHERE UserID = ?");
$stmt_teacher->execute([$_SESSION['user_id']]);
$teacher_id = $stmt_teacher->fetchColumn();

if (!$teacher_id) {
    echo "<div class='alert alert-danger'>Could not find teacher profile for this user.</div>";
    require_once 'layout_footer.php'; exit;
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

$monthly_report = [];
$days = [];

// *** FIX: Dynamic Named Placeholders ***
$course_placeholders = [];
$course_bind_params = [];
$i = 0; // Counter for unique placeholder names

foreach ($teacher_course_ids as $course_id) {
    $placeholder_name = ':course_' . $i;
    $course_placeholders[] = $placeholder_name;
    $course_bind_params[$placeholder_name] = $course_id;
    $i++;
}

$course_in_clause = implode(',', $course_placeholders);
// *** END FIX ***


if (!empty($teacher_course_ids)) {

    // --- Build Dynamic SQL Query ---
    $query_parts = [];
    // 1. Build the dynamic columns for each day of the month
    for ($d = 1; $d <= $num_days; $d++) {
        $date_col = date("Y-m-d", strtotime("$year-$month-$d"));
        $query_parts[] = "MAX(CASE WHEN AR.AttendanceDate = '$date_col' THEN AR.Status ELSE '' END) AS 'Day_$d'";
        $days[] = $d;
    }

    $dynamic_query = implode(', ', $query_parts);

    // 2. Build the final query, using ONLY named placeholders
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

    $stmt = $pdo->prepare($full_query);
    
    // Bind all named parameters in a single array
    $bind_values = array_merge(
        [
            ':start_date' => $date_start, 
            ':end_date' => $date_end
        ], 
        $course_bind_params // Contains :course_0, :course_1, etc.
    );
    
    // Line 85 is now the execute line
    $stmt->execute($bind_values); 
    $monthly_report = $stmt->fetchAll();
}
?>

<title>Monthly Attendance Report - Teacher</title>

<div class="page-header">
    <h1>Monthly Attendance Report</h1>
    <p>View day-by-day and total attendance for your classes.</p>
</div>

<div class="info-card mb-4">
    <form method="GET" action="reports_teacher_monthly.php" class="d-flex align-items-center justify-content-start">
        <label for="month" class="form-label me-2 mb-0 text-white">Select Month:</label>
        <select name="month" id="month" class="form-select me-2" style="width: 150px;">
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?php echo $m; ?>" <?php echo ($m == $month) ? 'selected' : ''; ?>>
                    <?php echo date('F', mktime(0, 0, 0, $m, 10)); ?>
                </option>
            <?php endfor; ?>
        </select>

        <label for="year" class="form-label me-2 mb-0 text-white">Year:</label>
        <select name="year" id="year" class="form-select me-2" style="width: 100px;">
            <?php for ($y = date('Y'); $y >= 2024; $y--): ?>
                <option value="<?php echo $y; ?>" <?php echo ($y == $year) ? 'selected' : ''; ?>>
                    <?php echo $y; ?>
                </option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="btn btn-gradient">Generate Report</button>
         <a href="export_teacher_monthly.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>" 
           class="btn btn-sm btn-outline-light ms-3" target="_blank">
            <i class="fas fa-file-csv me-1"></i> Export Data
        </a>
    </form>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">
            <h4 class="mb-3">Detailed Attendance for <?php echo date('F Y', strtotime($date_start)); ?></h4>

            <?php if (empty($monthly_report)): ?>
                <p class="text-white-50">No attendance records found for your courses in this month.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-striped" style="min-width: 1200px;">
                        <thead>
                            <tr>
                                <th rowspan="2" style="position: sticky; left: 0; background: #24243e; z-index: 11; min-width: 100px;">Course</th>
                                <th rowspan="2" style="position: sticky; left: 100px; background: #24243e; z-index: 10; min-width: 250px;">Student Name / Reg. No</th>
                                <th colspan="3" class="text-center" style="background: #302b63;">Monthly Summary</th>
                                <th colspan="<?php echo $num_days; ?>" class="text-center" style="background: #24243e;">Day-by-Day Status</th>
                            </tr>
                            <tr>
                                <th class="text-center" style="background: rgba(40, 167, 69, 0.5);">Present</th>
                                <th class="text-center" style="background: rgba(220, 53, 69, 0.5);">Total</th>
                                <th class="text-center" style="background: rgba(0, 175, 255, 0.2);">%</th>
                                <?php for ($d = 1; $d <= $num_days; $d++): ?>
                                    <th class="text-center"><?php echo $d; ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthly_report as $student_data): ?>
                                <?php
                                    $percent = $student_data['Percentage'];
                                    $row_class = '';
                                    if ($percent < 85 && $percent >= 75) $row_class = 'attendance-l';
                                    if ($percent < 75) $row_class = 'attendance-a';
                                ?>
                                <tr class="<?php echo $row_class; ?>">
                                    <td style="position: sticky; left: 0; background: inherit; z-index: 9;">
                                        <strong><?php echo htmlspecialchars($student_data['CourseID']); ?></strong>
                                    </td>
                                    <td style="position: sticky; left: 100px; background: inherit; z-index: 8;">
                                        <?php echo htmlspecialchars($student_data['FullName']); ?><br>
                                        <small class="text-white-50"><?php echo htmlspecialchars($student_data['RegistrationNo']); ?></small>
                                    </td>
                                    <td class="text-center"><?php echo $student_data['TotalPresent']; ?></td>
                                    <td class="text-center"><?php echo $student_data['TotalClasses']; ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">
                                            <?php echo $percent; ?>%
                                        </span>
                                    </td>
                                    <?php for ($i = 1; $i <= $num_days; $i++): ?>
                                        <?php
                                            $status = $student_data["Day_$i"];
                                            $class = '';
                                            switch ($status) {
                                                case 'Present': $class = 'attendance-p'; break;
                                                case 'Absent': $class = 'attendance-a'; break;
                                                case 'Leave': $class = 'attendance-l'; break;
                                            }
                                        ?>
                                        <td class="text-center <?php echo $class; ?>" style="padding: 0.5rem 0.3rem;">
                                            <?php echo ($status) ? substr($status, 0, 1) : '-'; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
             <a href="teacher_dashboard.php" class="btn btn-outline-light mt-4"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>