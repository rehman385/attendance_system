<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Admin');

// --- Data Fetching ---

// 1. Count Total Students
$stmt_students_count = $pdo->query("SELECT COUNT(*) FROM Students");
$total_students = $stmt_students_count->fetchColumn();

// 2. Count Total Teachers
$stmt_teachers_count = $pdo->query("SELECT COUNT(*) FROM Teachers");
$total_teachers = $stmt_teachers_count->fetchColumn();

// 3. Count Total Courses
$stmt_courses_count = $pdo->query("SELECT COUNT(*) FROM Courses");
$total_courses = $stmt_courses_count->fetchColumn();

// 4. Today's Attendance %
$present_today = 0; // Default value
$today_percentage = 0; // Default value
try {
    $stmt_today = $pdo->prepare("
        SELECT COUNT(DISTINCT StudentID)
        FROM AttendanceRecords
        WHERE AttendanceDate = CURDATE() AND Status = 'Present'
    ");
    $stmt_today->execute();
    $present_today = $stmt_today->fetchColumn();

    // Calculate percentage (avoid division by zero)
    if ($total_students > 0 && $present_today !== false) {
        $today_percentage = round(((int)$present_today / (int)$total_students) * 100);
    }
} catch (PDOException $e) {
    error_log("Error fetching today's attendance: " . $e->getMessage());
    $present_today = 'N/A';
    $today_percentage = 'N/A';
}


// 5. Recent Attendance Alerts
$recent_alerts = [];
try {
    $alerts_stmt = $pdo->query("
        SELECT AR.Status, AR.AttendanceDate, S.RegistrationNo, C.CourseID
        FROM AttendanceRecords AS AR
        JOIN Students AS S ON AR.StudentID = S.StudentID
        JOIN Courses AS C ON AR.CourseID = C.CourseID
        WHERE AR.Status IN ('Absent', 'Leave')
        ORDER BY AR.AttendanceDate DESC, S.RegistrationNo ASC
        LIMIT 5
    ");
    $recent_alerts = $alerts_stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching recent alerts: " . $e->getMessage());
}

?>

<title>Admin Dashboard</title>

<div class="page-header">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo $username; ?>! Manage all aspects of the system from here.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light"><i class="fas fa-users"></i></div>
            <h3>Total Students</h3>
            <div class="stat-value"><?php echo $total_students; ?></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light"><i class="fas fa-user-tie"></i></div>
            <h3>Total Teachers</h3>
            <div class="stat-value"><?php echo $total_teachers; ?></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light"><i class="fas fa-book"></i></div>
            <h3>Total Courses</h3>
            <div class="stat-value"><?php echo $total_courses; ?></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light">
                 <i class="fas fa-check-circle <?php echo (is_numeric($today_percentage) && $today_percentage > 80) ? 'text-success' : 'text-warning'; ?>"></i>
            </div>
            <h3>Today's Attendance</h3>
            <div class="stat-value"><?php echo is_numeric($today_percentage) ? $today_percentage . '%' : $today_percentage; ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="action-card">
            <h4><i class="fas fa-user-cog me-2"></i> Manage Students</h4>
            <p>Add, edit, or delete student accounts.</p>
            <a href="manage_students.php" class="btn btn-gradient mt-auto">Go to Students <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="action-card">
            <h4><i class="fas fa-chalkboard-teacher me-2"></i> Manage Teachers</h4>
            <p>Add, edit, delete teacher accounts.</p>
            <a href="manage_teachers.php" class="btn btn-gradient mt-auto">Go to Teachers <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="action-card">
            <h4><i class="fas fa-book me-2"></i> Manage Courses</h4>
            <p>Add, edit, delete courses and assign teachers.</p>
            <a href="manage_courses.php" class="btn btn-gradient mt-auto">Go to Courses <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="action-card">
            <h4><i class="fas fa-clock me-2"></i> Manage Timetable</h4>
            <p>Define weekly class schedule and locations.</p>
            <a href="manage_timetable.php" class="btn btn-gradient mt-auto">Go to Timetable <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="action-card">
            <h4><i class="fas fa-chart-line me-2"></i> Attendance Reports</h4>
            <p>Generate monthly and custom attendance reports.</p>
            <a href="reports_attendance_monthly.php" class="btn btn-gradient mt-auto">Go to Reports <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
     <div class="col-lg-3 col-md-6">
        <div class="action-card">
            <h4><i class="fas fa-cogs me-2"></i> System Settings</h4>
            <p>Configure academic year and semester.</p>
            <a href="settings.php" class="btn btn-gradient mt-auto">Go to Settings <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">
            <h4><i class="fas fa-flag me-2"></i> Recent Attendance Alerts</h4>
            <?php if (empty($recent_alerts)): ?>
                <p class="mt-3 text-white-50">No recent 'Absent' or 'Leave' records found. Great!</p>
            <?php else: ?>
                 <div class="table-responsive">
                    <table class="table table-hover mt-3">
                        <thead>
                            <tr><th>Student</th><th>Course</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_alerts as $alert): ?>
                                <tr class="<?php echo ($alert['Status'] == 'Absent') ? 'attendance-a' : 'attendance-l'; ?>">
                                    <td><?php echo htmlspecialchars($alert['RegistrationNo']); ?></td>
                                    <td><?php echo htmlspecialchars($alert['CourseID']); ?></td>
                                    <td>
                                        <?php if ($alert['Status'] == 'Absent'): ?>
                                            <span class="badge bg-danger">Absent</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Leave</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($alert['AttendanceDate']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>