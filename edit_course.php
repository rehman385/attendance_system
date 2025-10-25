<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');

// STEP 2: Get Course ID from URL
if (!isset($_GET['id'])) { // CourseID is usually alphanumeric, no need for INT filter
    header("Location: manage_courses.php?error=missing_id"); exit;
}
$course_id_param = $_GET['id'];

// STEP 3: Fetch Existing Course Data
$stmt_course = $pdo->prepare("SELECT * FROM Courses WHERE CourseID = ?");
$stmt_course->execute([$course_id_param]);
$course = $stmt_course->fetch();

if (!$course) {
    header("Location: manage_courses.php?error=not_found"); exit;
}

// STEP 4: Fetch List of All Teachers
$stmt_teachers = $pdo->query("SELECT TeacherID, FullName FROM Teachers ORDER BY FullName");
$teachers = $stmt_teachers->fetchAll();

?>

<title>Edit Course</title>

<div class="page-header">
    <h1>Edit Course: <?php echo htmlspecialchars($course['CourseID']); ?></h1>
    <p>Update course details and assign a teacher.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_course_edit.php" method="POST">
                <input type="hidden" name="CourseID" value="<?php echo htmlspecialchars($course['CourseID']); ?>">

                 <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php
                            if ($_GET['error'] == 'missingfields') echo 'Error: Please fill in all fields.';
                            else echo 'An unexpected error occurred.';
                        ?>
                    </div>
                <?php endif; ?>


                <div class="mb-3">
                    <label for="CourseName" class="form-label">Course Name</label>
                    <input type="text" class="form-control" id="CourseName" name="CourseName"
                           value="<?php echo htmlspecialchars($course['CourseName']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="CreditHours" class="form-label">Credit Hours</label>
                    <input type="text" class="form-control" id="CreditHours" name="CreditHours"
                           value="<?php echo htmlspecialchars($course['CreditHours']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="TeacherID" class="form-label">Assign Teacher</label>
                    <select class="form-select" id="TeacherID" name="TeacherID">
                        <option value="">-- Not Assigned --</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?php echo $teacher['TeacherID']; ?>"
                                <?php echo ($course['TeacherID'] == $teacher['TeacherID']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($teacher['FullName']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text text-white-50">Select the teacher responsible for this course.</div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update Course
                </button>
                <a href="manage_courses.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>