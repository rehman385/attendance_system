<?php
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');

// Fetch courses needed for the dropdown
$stmt_courses = $pdo->query("SELECT CourseID, CourseName FROM Courses ORDER BY CourseID");
$courses = $stmt_courses->fetchAll();

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>

<title>Add Schedule Slot</title>

<div class="page-header">
    <h1>Add New Class Slot</h1>
    <p>Define a new weekly class time and location.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_schedule_add.php" method="POST">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">An error occurred. Please check your inputs.</div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="CourseID" class="form-label">Course</label>
                    <select class="form-select" id="CourseID" name="CourseID" required>
                        <option value="">-- Select Course --</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo htmlspecialchars($course['CourseID']); ?>">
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
                                <option value="<?php echo $day; ?>"><?php echo $day; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="Location" name="Location" placeholder="e.g., Lab-C or Room 101" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="StartTime" class="form-label">Start Time</label>
                        <input type="time" class="form-control" id="StartTime" name="StartTime" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="EndTime" class="form-label">End Time</label>
                        <input type="time" class="form-control" id="EndTime" name="EndTime" required>
                    </div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Save Class Slot
                </button>
                <a href="manage_timetable.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>