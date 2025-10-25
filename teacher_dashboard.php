<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Teacher');

// --- Determine Date ---
$selected_date = $_GET['date'] ?? date('Y-m-d'); 
if (!DateTime::createFromFormat('Y-m-d', $selected_date)) {
    $selected_date = date('Y-m-d'); 
}
$day_of_week = date('l', strtotime($selected_date)); 

// --- Data Fetching ---

// 1. Get the logged-in Teacher's ID
$stmt_teacher = $pdo->prepare("SELECT TeacherID FROM Teachers WHERE UserID = ?");
$stmt_teacher->execute([$_SESSION['user_id']]);
$teacher_id = $stmt_teacher->fetchColumn();

if (!$teacher_id) {
    echo "<div class='alert alert-danger'>Could not find teacher profile for this user.</div>";
    require_once 'layout_footer.php'; exit;
}

// 2. Get Schedule for the Selected Day for this Teacher
$schedule_stmt = $pdo->prepare("
    SELECT T.ScheduleID, T.StartTime, T.EndTime, T.Location, C.CourseID, C.CourseName
    FROM Timetable AS T
    JOIN Courses AS C ON T.CourseID = C.CourseID
    WHERE C.TeacherID = ? AND T.DayOfWeek = ?
    ORDER BY T.StartTime
");
$schedule_stmt->execute([$teacher_id, $day_of_week]);
$day_schedule = $schedule_stmt->fetchAll();

// 3. Get All Assigned Courses for this Teacher (for export buttons)
$courses_stmt = $pdo->prepare("SELECT CourseID, CourseName FROM Courses WHERE TeacherID = ? ORDER BY CourseID");
$courses_stmt->execute([$teacher_id]);
$my_courses = $courses_stmt->fetchAll();

// 4. Get Average Attendance
$avg_stmt = $pdo->prepare("
    SELECT AVG(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) * 100 AS AverageAttendance
    FROM AttendanceRecords AS AR
    JOIN Courses AS C ON AR.CourseID = C.CourseID
    WHERE C.TeacherID = ?
");
$avg_stmt->execute([$teacher_id]);
$average_result = $avg_stmt->fetch();
$my_class_average = ($average_result && $average_result['AverageAttendance'] !== null) ? round($average_result['AverageAttendance'], 1) : 0;

?>

<title>Teacher Dashboard</title>

<div class="page-header">
    <h1>Teacher Dashboard</h1>
    <p>Welcome, **<?php echo $username; ?>**! Manage your classes and take attendance.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 offset-md-3">
         <div class="info-card p-3">
             <form method="GET" action="teacher_dashboard.php" class="d-flex align-items-center justify-content-center">
                 <label for="date-select" class="form-label me-2 mb-0 text-nowrap">Select Date:</label>
                 <input type="date" id="date-select" name="date" class="form-control me-2" style="width: auto;"
                        value="<?php echo htmlspecialchars($selected_date); ?>">
                 <button type="submit" class="btn btn-gradient btn-sm">View Schedule</button>
             </form>
         </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="info-card">
            <h4><i class="fas fa-calendar-day me-2"></i> Schedule for <?php echo date("l, F j, Y", strtotime($selected_date)); ?></h4>
             <?php if (isset($_GET['success']) && $_GET['success'] == 'attendance_saved'): ?>
                <div class="alert alert-success mt-3">Attendance saved successfully!</div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger mt-3">
                    <?php
                        echo 'An error occurred. Please check the attendance details.';
                    ?>
                </div>
            <?php endif; ?>

            <?php if (empty($day_schedule)): ?>
                <p class="mt-3 text-white-50">You have no classes scheduled for this day (<?php echo $day_of_week; ?>).</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mt-3">
                        <thead>
                            <tr>
                                <th>Time</th><th>Course ID</th><th>Course Name</th><th>Location</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($day_schedule as $class): ?>
                                <tr>
                                    <td><?php echo date("g:i A", strtotime($class['StartTime'])); ?> - <?php echo date("g:i A", strtotime($class['EndTime'])); ?></td>
                                    <td><?php echo htmlspecialchars($class['CourseID']); ?></td>
                                    <td><?php echo htmlspecialchars($class['CourseName']); ?></td>
                                    <td><?php echo htmlspecialchars($class['Location'] ?? 'N/A'); ?></td>
                                    <td>
                                        <a href="attendance_take.php?schedule_id=<?php echo $class['ScheduleID']; ?>&date=<?php echo $selected_date; ?>" class="btn btn-gradient btn-sm">
                                            <i class="fas fa-edit me-1"></i> View/Edit Attendance
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="info-card">
            <h4><i class="fas fa-book-reader me-2"></i> My Assigned Courses & Export</h4>
            <?php if (empty($my_courses)): ?>
                <p class="mt-3 text-white-50">You are not assigned to any courses yet.</p>
            <?php else: ?>
                 <div class="table-responsive">
                    <table class="table mt-3">
                        <thead>
                            <tr><th>Course ID</th><th>Course Name</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($my_courses as $course): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($course['CourseID']); ?></strong></td>
                                <td><?php echo htmlspecialchars($course['CourseName']); ?></td>
                                <td>
                                    <a href="export_attendance.php?course_id=<?php echo htmlspecialchars($course['CourseID']); ?>" class="btn btn-sm btn-outline-light me-2" target="_blank">
                                        <i class="fas fa-file-csv me-1"></i> Export CSV
                                    </a>
                                </td>
                             </tr>
                            <?php endforeach; ?>
                        </tbody>
                     </table>
                 </div>
                 
                 <a href="teacher_profile.php" class="btn btn-outline-light btn-sm mt-3 me-2">
                     <i class="fas fa-user-circle me-1"></i> Edit My Profile
                 </a>
                 
                 <a href="reports_teacher_monthly.php" class="btn btn-gradient btn-sm mt-3">
                     <i class="fas fa-chart-bar me-1"></i> View Monthly Pivot Report
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-5">
        <div class="stat-card">
            <div class="stat-icon gradient-text-light"><i class="fas fa-percentage"></i></div>
            <h3>My Class Avg. Attendance</h3>
            <div class="stat-value"><?php echo $my_class_average; ?>%</div>
            <p class="text-white-50 mb-0 mt-2">Overall average across all your classes.</p>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>