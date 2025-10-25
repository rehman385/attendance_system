<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Student');

// STEP 2: Get Course ID and Student ID
if (!isset($_GET['course_id'])) {
    header("Location: student_dashboard.php?error=missing_course_id");
    exit;
}
$course_id_param = $_GET['course_id']; // Keep raw for query

// Get the logged-in Student's ID
$stmt_student = $pdo->prepare("SELECT StudentID FROM Students WHERE UserID = ?");
$stmt_student->execute([$_SESSION['user_id']]);
$student_id = $stmt_student->fetchColumn();

if (!$student_id) {
    // Handle error: Student profile not found for this user
    echo "<div class='alert alert-danger'>Student profile not found.</div>";
    require_once 'layout_footer.php'; exit;
}

// STEP 3: Fetch Course Name
$stmt_course = $pdo->prepare("SELECT CourseName FROM Courses WHERE CourseID = ?");
$stmt_course->execute([$course_id_param]);
$course_name = $stmt_course->fetchColumn();

if (!$course_name) {
    header("Location: student_dashboard.php?error=invalid_course_id");
    exit;
}

// STEP 4: Fetch Attendance Log for this student and course
$stmt_log = $pdo->prepare("
    SELECT AttendanceDate, Status
    FROM AttendanceRecords
    WHERE StudentID = ? AND CourseID = ?
    ORDER BY AttendanceDate DESC
");
$stmt_log->execute([$student_id, $course_id_param]);
$attendance_log = $stmt_log->fetchAll();

?>

<title>Attendance Log - <?php echo htmlspecialchars($course_id_param); ?></title>

<div class="page-header">
    <h1>Attendance Log</h1>
    <p>
        <strong>Student:</strong> <?php echo $username; ?> <br>
        <strong>Course:</strong> <?php echo htmlspecialchars($course_name); ?> (<?php echo htmlspecialchars($course_id_param); ?>)
    </p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">
            <h4 class="mb-3">Attendance History</h4>
            <?php if (empty($attendance_log)): ?>
                <p class="text-white-50">No attendance records found for this course.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-striped table-hover"> <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance_log as $record): ?>
                                <tr>
                                    <td><?php echo date("D, M j, Y", strtotime($record['AttendanceDate'])); ?></td>
                                    <td>
                                        <?php
                                        $status = htmlspecialchars($record['Status']);
                                        $badge_class = '';
                                        switch ($status) {
                                            case 'Present': $badge_class = 'bg-success'; break;
                                            case 'Absent': $badge_class = 'bg-danger'; break;
                                            case 'Leave': $badge_class = 'bg-warning text-dark'; break; // Added text-dark for warning
                                        }
                                        echo "<span class='badge $badge_class'>$status</span>";
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
             <a href="<?php echo $dashboard_url; ?>" class="btn btn-outline-light mt-4"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>