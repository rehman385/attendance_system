<?php
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');

// --- Data Fetching ---

// 1. Get and Validate Schedule ID
$schedule_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$schedule_id) {
    header("Location: manage_timetable.php?error=invalid_id"); exit;
}

// 2. Fetch Existing Slot Data
$stmt_slot = $pdo->prepare("SELECT * FROM Timetable WHERE ScheduleID = ?");
$stmt_slot->execute([$schedule_id]);
$slot = $stmt_slot->fetch();

if (!$slot) {
    header("Location: manage_timetable.php?error=not_found"); exit;
}

// 3. Fetch all courses for the dropdown
$stmt_courses = $pdo->query("SELECT CourseID, CourseName FROM Courses ORDER BY CourseID");
$courses = $stmt_courses->fetchAll();

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>

<title>Edit Schedule Slot</title>

<div class="page-header">
    <h1>Edit Class Slot (ID: <?php echo $schedule_id; ?>)</h1>
    <p>Modify the class time, course, or location.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_schedule_edit.php" method="POST">
                <input type="hidden" name="ScheduleID" value="<?php echo $schedule_id; ?>">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php
                            if ($_GET['error'] == 'missingfields') echo 'Error: Please fill in all required fields.';
                            elseif ($_GET['error'] == 'time_invalid') echo 'Error: End Time must be after Start Time.';
                            elseif ($_GET['error'] == 'dberror') echo 'Error: A database error occurred during update.';
                            else echo 'An unexpected error occurred.';
                        ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="CourseID" class="form-label">Course</label>
                    <select class="form-select" id="CourseID" name="CourseID" required>
                        <option value="">-- Select Course --</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo htmlspecialchars($course['CourseID']); ?>"
                                <?php echo ($slot['CourseID'] == $course['CourseID']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['CourseID'] . ' - ' . $course['CourseName']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="DayOfWeek" class="form-label">Day of Week</label>
                        <select class="form-select" id="DayOfWeek" name="DayOfWeek" required>
                            <option value="">-- Select Day --</option>
                            <?php foreach ($days as $day): ?>
                                <option value="<?php echo $day; ?>"
                                    <?php echo ($slot['DayOfWeek'] == $day) ? 'selected' : ''; ?>>
                                    <?php echo $day; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="Location" name="Location" 
                               value="<?php echo htmlspecialchars($slot['Location']); ?>" placeholder="e.g., Lab-C or Room 101" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="StartTime" class="form-label">Start Time</label>
                        <input type="time" class="form-control" id="StartTime" name="StartTime" 
                               value="<?php echo date('H:i', strtotime($slot['StartTime'])); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="EndTime" class="form-label">End Time</label>
                        <input type="time" class="form-control" id="EndTime" name="EndTime" 
                               value="<?php echo date('H:i', strtotime($slot['EndTime'])); ?>" required>
                    </div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update Slot
                </button>
                <a href="manage_timetable.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>