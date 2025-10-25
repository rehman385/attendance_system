<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; 
check_auth('Student'); 

// --- Data Fetching ---

// 1. Get the logged-in Student's ID
$stmt = $pdo->prepare("SELECT StudentID FROM Students WHERE UserID = ?");
$stmt->execute([$_SESSION['user_id']]);
$student_id = $stmt->fetchColumn();

if (!$student_id) {
    echo "<div class='alert alert-danger'>Error: Could not find student profile.</div>";
    require_once 'layout_footer.php'; exit;
}

// 2. Get Overall Stats for this Student
$stats_stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS TotalCount,
        SUM(CASE WHEN Status = 'Present' THEN 1 ELSE 0 END) AS PresentCount,
        SUM(CASE WHEN Status = 'Absent' THEN 1 ELSE 0 END) AS AbsentCount
    FROM AttendanceRecords
    WHERE StudentID = ?
");
$stats_stmt->execute([$student_id]);
$stats = $stats_stmt->fetch();

$total_classes = $stats['TotalCount'] ?? 0;
$total_present = $stats['PresentCount'] ?? 0;
$total_absent = $stats['AbsentCount'] ?? 0;

if ($total_classes > 0) {
    $overall_percentage = round(($total_present / $total_classes) * 100);
} else {
    $overall_percentage = 0;
}

// 3. Get Attendance Report by Course
$report_stmt = $pdo->prepare("
    SELECT
        C.CourseID,
        C.CourseName,
        SUM(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) AS Attended,
        COUNT(AR.AttendanceID) AS TotalClasses,
        (SUM(CASE WHEN AR.Status = 'Present' THEN 1 ELSE 0 END) / COUNT(AR.AttendanceID)) * 100 AS Percentage
    FROM AttendanceRecords AS AR
    JOIN Courses AS C ON AR.CourseID = C.CourseID
    WHERE AR.StudentID = ?
    GROUP BY C.CourseID, C.CourseName
    ORDER BY C.CourseID
");
$report_stmt->execute([$student_id]);
$course_report = $report_stmt->fetchAll();

?>

<title>Student Dashboard</title>

<div class="page-header">
    <h1>Student Dashboard</h1>
    <p>Welcome, <?php echo $username; ?>! View your attendance and schedule.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light"><i class="fas fa-chart-pie"></i></div>
            <h3>Overall Attendance</h3>
            <div class="stat-value"><?php echo $overall_percentage; ?>%</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light"><i class="fas fa-user-check text-success"></i></div>
            <h3>Total Present</h3>
            <div class="stat-value"><?php echo $total_present; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-white">
            <div class="stat-icon gradient-text-light"><i class="fas fa-user-times text-danger"></i></div>
            <h3>Total Absent</h3>
            <div class="stat-value"><?php echo $total_absent; ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
         <div class="action-card">
             <h4><i class="fas fa-calendar-alt me-2"></i> View My Timetable</h4>
             <p>Check your weekly class schedule and locations.</p>
             <a href="timetable_student.php" class="btn btn-gradient mt-auto">View Timetable <i class="fas fa-arrow-right ms-1"></i></a>
         </div>
    </div>
    <div class="col-md-4">
         <div class="action-card">
             <h4><i class="fas fa-user-circle me-2"></i> Edit My Profile</h4>
             <p>Update your personal info or change your password.</p>
             <a href="student_profile.php" class="btn btn-gradient mt-auto">Go to Profile <i class="fas fa-arrow-right ms-1"></i></a>
         </div>
    </div>
    <div class="col-md-4">
        <div class="action-card">
            <h4><i class="fas fa-chart-line me-2"></i> Monthly Report</h4>
            <p>View day-by-day attendance for a selected month.</p>
            <a href="reports_student_monthly.php" class="btn btn-gradient mt-auto">View Report <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</div>


<div class="row g-4">
    <div class="col-12">
        <div class="info-card">
            <h4><i class="fas fa-clipboard-check me-2"></i> My Attendance Report</h4>
            <?php if (empty($course_report)): ?>
                <p class="mt-3 text-white-50">No attendance records found for you yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mt-3">
                        <thead>
                            <tr>
                                <th>Course ID</th>
                                <th>Course Name</th>
                                <th>Attended</th>
                                <th>Total Classes</th>
                                <th>Percentage</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($course_report as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['CourseID']); ?></td>
                                    <td><?php echo htmlspecialchars($course['CourseName']); ?></td>
                                    <td><?php echo $course['Attended']; ?></td>
                                    <td><?php echo $course['TotalClasses']; ?></td>
                                    <td>
                                        <?php
                                            $percent = round($course['Percentage']);
                                            $badge_class = 'bg-success';
                                            if ($percent < 85) $badge_class = 'bg-warning text-dark'; 
                                            if ($percent < 75) $badge_class = 'bg-danger';
                                            echo "<span class='badge $badge_class'>$percent%</span>";
                                        ?>
                                    </td>
                                    <td>
                                        <a href="attendance_log_student.php?course_id=<?php echo htmlspecialchars($course['CourseID']); ?>" class="btn btn-outline-light btn-sm">
                                           <i class="fas fa-list-ul me-1"></i> View Log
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

<?php require_once 'layout_footer.php'; ?>