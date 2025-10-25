<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Student');

// 2. Get the logged-in Student's ID
$stmt_student = $pdo->prepare("SELECT StudentID FROM Students WHERE UserID = ?");
$stmt_student->execute([$_SESSION['user_id']]);
$student_id = $stmt_student->fetchColumn();

if (!$student_id) {
    echo "<div class='alert alert-danger'>Could not find student profile for this user.</div>";
    require_once 'layout_footer.php'; exit;
}

// --- Report Date Logic ---
$current_year = date('Y');
$current_month = date('m');

// Get selected month/year from URL, or use current
$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT) ?? $current_year;
$month = filter_input(INPUT_GET, 'month', FILTER_VALIDATE_INT) ?? $current_month;

// Validate month/year bounds
if ($year < 2024 || $year > 2050 || $month < 1 || $month > 12) {
    $year = $current_year;
    $month = $current_month;
}

// Set start and end dates for the month
$date_start = date("$year-$month-01");
$date_end = date("Y-m-t", strtotime($date_start));
$num_days = date('t', strtotime($date_start)); // Number of days in the month

$monthly_report = [];
$days = [];

// --- Build Dynamic SQL Query for Pivot Table ---

// Dynamic column generation for each day of the month
$query_parts = [];
for ($i = 1; $i <= $num_days; $i++) {
    $date_col = date("Y-m-d", strtotime("$year-$month-$i"));
    $query_parts[] = "MAX(CASE WHEN AR.AttendanceDate = '$date_col' THEN AR.Status ELSE '' END) AS 'Day_$i'";
    $days[] = $i;
}

$dynamic_query = implode(', ', $query_parts);

// Build the final query
$full_query = "
    SELECT
        C.CourseID,
        C.CourseName,
        SUM(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) AS TotalPresent,
        COUNT(AR.AttendanceID) AS TotalClasses,
        ROUND( (SUM(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) / COUNT(AR.AttendanceID)) * 100, 1) AS Percentage,
        {$dynamic_query}
    FROM AttendanceRecords AS AR
    JOIN Courses AS C ON AR.CourseID = C.CourseID
    WHERE 
        AR.StudentID = :student_id AND 
        AR.AttendanceDate >= :start_date AND AR.AttendanceDate <= :end_date
    GROUP BY C.CourseID, C.CourseName
    ORDER BY C.CourseID
";

$stmt = $pdo->prepare($full_query);

// Bind named parameters
$bind_values = [
    ':student_id' => $student_id,
    ':start_date' => $date_start,
    ':end_date' => $date_end
];

$stmt->execute($bind_values); 
$monthly_report = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all courses for the dropdown/selector on the dashboard (if you choose to use it later)
// For this simple report, we show all courses the student has a record for.
?>

<title>My Monthly Attendance Report</title>

<div class="page-header">
    <h1>Monthly Attendance Report</h1>
    <p>View your day-by-day attendance for the selected month.</p>
</div>

<div class="info-card mb-4">
    <form method="GET" action="reports_student_monthly.php" class="d-flex align-items-center justify-content-start">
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
    </form>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">
            <h4 class="mb-3">Detailed Attendance for <?php echo date('F Y', strtotime($date_start)); ?></h4>

            <?php if (empty($monthly_report)): ?>
                <p class="text-white-50">No attendance records found for you in this month.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-striped" style="min-width: 1000px;">
                        <thead>
                            <tr>
                                <th rowspan="2" style="position: sticky; left: 0; background: #24243e; z-index: 11; min-width: 180px;">Course Name / ID</th>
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
                            <?php foreach ($monthly_report as $course_data): ?>
                                <?php
                                    $percent = $course_data['Percentage'];
                                    $row_class = '';
                                    if ($percent < 85 && $percent >= 75) $row_class = 'attendance-l';
                                    if ($percent < 75) $row_class = 'attendance-a';
                                ?>
                                <tr class="<?php echo $row_class; ?>">
                                    <td style="position: sticky; left: 0; background: inherit; z-index: 9;">
                                        <?php echo htmlspecialchars($course_data['CourseName']); ?><br>
                                        <small class="text-white-50"><?php echo htmlspecialchars($course_data['CourseID']); ?></small>
                                    </td>
                                    <td class="text-center"><?php echo $course_data['TotalPresent']; ?></td>
                                    <td class="text-center"><?php echo $course_data['TotalClasses']; ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">
                                            <?php echo $percent; ?>%
                                        </span>
                                    </td>
                                    <?php for ($i = 1; $i <= $num_days; $i++): ?>
                                        <?php
                                            $status = $course_data["Day_$i"];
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
             <a href="student_dashboard.php" class="btn btn-outline-light mt-4"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>