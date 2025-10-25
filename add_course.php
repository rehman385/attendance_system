<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');
?>

<title>Add New Course</title>

<div class="page-header">
    <h1>Add New Course</h1>
    <p>Define a new course for the system.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_course_add.php" method="POST">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php
                            if ($_GET['error'] == 'duplicate') echo 'Error: A course with that Course ID already exists.';
                            elseif ($_GET['error'] == 'missingfields') echo 'Error: Please fill in all fields.';
                            else echo 'An unexpected error occurred.';
                        ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="CourseID" class="form-label">Course ID</label>
                    <input type="text" class="form-control" id="CourseID" name="CourseID" placeholder="e.g., CS-308" required>
                    <div class="form-text text-white-50">Must be unique.</div>
                </div>

                <div class="mb-3">
                    <label for="CourseName" class="form-label">Course Name</label>
                    <input type="text" class="form-control" id="CourseName" name="CourseName" placeholder="e.g., Web Development" required>
                </div>

                <div class="mb-3">
                    <label for="CreditHours" class="form-label">Credit Hours</label>
                    <input type="text" class="form-control" id="CreditHours" name="CreditHours" placeholder="e.g., 3 (2+1)" required>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Save Course
                </button>
                <a href="manage_courses.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>