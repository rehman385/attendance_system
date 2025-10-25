<?php
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');

// Set defaults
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

// Prepare the complex SQL query
$query_parts = [];
$days = [];

// Build the dynamic part of the SQL query for each day of the month
for ($i = 1; $i <= $num_days; $i++) {
    $date_col = date("Y-m-d", strtotime("$year-$month-$i"));
    $query_parts[] = "MAX(CASE WHEN AR.AttendanceDate = '$date_col' THEN AR.Status ELSE '' END) AS 'Day_$i'";
    $days[] = $i;
}

$dynamic_query = implode(', ', $query_parts);

$full_query = "
    SELECT
        S.RegistrationNo,
        S.FullName,
        {$dynamic_query}
    FROM Students AS S
    LEFT JOIN AttendanceRecords AS AR ON S.StudentID = AR.StudentID
        AND AR.AttendanceDate >= :start_date AND AR.AttendanceDate <= :end_date
    GROUP BY S.StudentID, S.FullName
    ORDER BY S.RegistrationNo
";

$stmt = $pdo->prepare($full_query);
$stmt->bindParam(':start_date', $date_start);
$stmt->bindParam(':end_date', $date_end);
$stmt->execute();
$monthly_report = $stmt->fetchAll();

?>

<title>Monthly Attendance Report</title>

<div class="page-header">
    <h1>Monthly Attendance Report</h1>
    <p>View day-by-day attendance for the entire month.</p>
</div>

<div class="info-card mb-4">
    <form method="GET" action="reports_attendance_monthly.php" class="d-flex align-items-center">
        <label for="month" class="form-label me-2 mb-0">Select Month:</label>
        <select name="month" id="month" class="form-select me-2" style="width: 150px;">
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?php echo $m; ?>" <?php echo ($m == $month) ? 'selected' : ''; ?>>
                    <?php echo date('F', mktime(0, 0, 0, $m, 10)); ?>
                </option>
            <?php endfor; ?>
        </select>

        <label for="year" class="form-label me-2 mb-0">Year:</label>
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
            <h4 class="mb-3">Attendance for <?php echo date('F Y', strtotime($date_start)); ?></h4>

            <?php if (empty($monthly_report)): ?>
                <p class="text-white-50">No students or attendance records found for this period.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th style="position: sticky; left: 0; background: #24243e; z-index: 10;">Registration No</th>
                                <th style="min-width: 200px;">Full Name</th>
                                <?php foreach ($days as $day): ?>
                                    <th class="text-center"><?php echo $day; ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthly_report as $student_data): ?>
                                <tr>
                                    <td style="position: sticky; left: 0; background: #0f0c29; z-index: 9;">
                                        <strong><?php echo htmlspecialchars($student_data['RegistrationNo']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($student_data['FullName']); ?></td>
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
                                        <td class="text-center <?php echo $class; ?>">
                                            <?php echo ($status) ? substr($status, 0, 1) : '-'; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
             <a href="admin_dashboard.php" class="btn btn-outline-light mt-4"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>