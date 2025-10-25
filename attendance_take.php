<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Teacher');

// STEP 2: Get Inputs & Validate
if (!isset($_GET['schedule_id']) || !filter_var($_GET['schedule_id'], FILTER_VALIDATE_INT)) {
    header("Location: teacher_dashboard.php?error=invalid_schedule_id"); exit;
}
$schedule_id = $_GET['schedule_id'];

// Use the date from URL, default to today if not provided
$selected_date = $_GET['date'] ?? date('Y-m-d');
// Validate the date format
if (!DateTime::createFromFormat('Y-m-d', $selected_date)) {
     header("Location: teacher_dashboard.php?error=invalid_date_format"); exit;
}


// STEP 3: Fetch Class Info (same as before)
$stmt_class = $pdo->prepare("
    SELECT C.CourseID, C.CourseName, T.StartTime, T.EndTime
    FROM Timetable AS T JOIN Courses AS C ON T.CourseID = C.CourseID
    WHERE T.ScheduleID = ?
");
$stmt_class->execute([$schedule_id]);
$class_info = $stmt_class->fetch();

if (!$class_info) {
    header("Location: teacher_dashboard.php?error=class_not_found"); exit;
}
$course_id = $class_info['CourseID'];
$course_name = $class_info['CourseName'];
$start_time = date("g:i A", strtotime($class_info['StartTime']));
$end_time = date("g:i A", strtotime($class_info['EndTime']));

// STEP 4: Fetch Existing Attendance Records for the SELECTED Date
$stmt_existing = $pdo->prepare("
    SELECT StudentID, Status FROM AttendanceRecords WHERE CourseID = ? AND AttendanceDate = ?
");
$stmt_existing->execute([$course_id, $selected_date]); // Use $selected_date here
$existing_statuses = $stmt_existing->fetchAll(PDO::FETCH_KEY_PAIR);

// STEP 5: Fetch Full Student List (same as before)
$stmt_students = $pdo->query("SELECT StudentID, RegistrationNo, FullName FROM Students ORDER BY RegistrationNo");
$students = $stmt_students->fetchAll();

?>

<title>Attendance - <?php echo htmlspecialchars($course_id); ?></title>

<div class="page-header">
    <h1>Attendance Record</h1>
    <p>
        <strong>Course:</strong> <?php echo htmlspecialchars($course_name); ?> (<?php echo htmlspecialchars($course_id); ?>) <br>
        <strong>Time:</strong> <?php echo $start_time; ?> - <?php echo $end_time; ?> <br>
        <strong>Date:</strong> <?php echo date("l, F j, Y", strtotime($selected_date)); // Use selected date ?>
    </p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">
            <h4 class="mb-4">Mark Attendance for <?php echo date("M j, Y", strtotime($selected_date)); ?></h4>

             <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    Error saving attendance. Please try again.
                    <?php if ($_GET['error'] == 'database_error') echo ' (Database Error)'; ?>
                 </div>
            <?php endif; ?>

            <form action="handle_attendance_take.php" method="POST">
                <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($selected_date); ?>">
                <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course_id); ?>">
                <input type="hidden" name="schedule_id" value="<?php echo $schedule_id; ?>"> <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Reg. No</th><th>Full Name</th><th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student):
                                $student_id = $student['StudentID'];
                                // Default to 'Absent' if no record exists for this date
                                $current_status = $existing_statuses[$student_id] ?? 'Absent';
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($student['RegistrationNo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['FullName']); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group" aria-label="Attendance Status for <?php echo htmlspecialchars($student['RegistrationNo']); ?>">
                                            <input type="radio" class="btn-check" name="status[<?php echo $student_id; ?>]" id="status_<?php echo $student_id; ?>_p" value="Present" autocomplete="off" <?php echo ($current_status == 'Present') ? 'checked' : ''; ?>>
                                            <label class="btn btn-sm btn-outline-success" for="status_<?php echo $student_id; ?>_p">Present</label>

                                            <input type="radio" class="btn-check" name="status[<?php echo $student_id; ?>]" id="status_<?php echo $student_id; ?>_a" value="Absent" autocomplete="off" <?php echo ($current_status == 'Absent') ? 'checked' : ''; ?>>
                                            <label class="btn btn-sm btn-outline-danger" for="status_<?php echo $student_id; ?>_a">Absent</label>

                                            <input type="radio" class="btn-check" name="status[<?php echo $student_id; ?>]" id="status_<?php echo $student_id; ?>_l" value="Leave" autocomplete="off" <?php echo ($current_status == 'Leave') ? 'checked' : ''; ?>>
                                            <label class="btn btn-sm btn-outline-warning" for="status_<?php echo $student_id; ?>_l">Leave</label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient btn-lg">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
                <a href="<?php echo $dashboard_url; ?>?date=<?php echo $selected_date; ?>" class="btn btn-outline-light ms-2">Back to Schedule</a>

            </form>

        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>