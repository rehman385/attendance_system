<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');

// STEP 2: Fetch Course Data with Teacher Names
$stmt = $pdo->query("
    SELECT
        C.CourseID,
        C.CourseName,
        C.CreditHours,
        T.FullName AS TeacherName
    FROM Courses AS C
    LEFT JOIN Teachers AS T ON C.TeacherID = T.TeacherID
    ORDER BY C.CourseID
");
$courses = $stmt->fetchAll();
?>

<title>Manage Courses</title>

<div class="page-header">
    <h1>Manage Courses</h1>
    <p>Add, edit, or view course details and assigned teachers.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">

            <div class="mb-4 d-flex justify-content-between">
                <a href="add_course.php" class="btn btn-gradient">
                    <i class="fas fa-plus me-2"></i> Add New Course
                </a>
                 <a href="admin_dashboard.php" class="btn btn-outline-light">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>


            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                        if ($_GET['success'] == 'course_added') echo 'Course added successfully!';
                        if ($_GET['success'] == 'course_updated') echo 'Course updated successfully!';
                        if ($_GET['success'] == 'course_deleted') echo 'Course deleted successfully! Note: Timetable and attendance records for this course were also removed.';
                    ?>
                </div>
            <?php endif; ?>
             <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php
                        if ($_GET['error'] == 'duplicate') echo 'Error: A course with that Course ID already exists.';
                        if ($_GET['error'] == 'delete_failed') echo 'Error: Course deletion failed due to a database issue.';
                        if ($_GET['error'] == 'missingfields') echo 'Error: Please fill in all fields.';
                        if ($_GET['error'] == 'missing_id') echo 'Error: Invalid Course ID provided.';
                        else echo 'An unexpected error occurred.';
                    ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course ID</th>
                            <th>Course Name</th>
                            <th>Credit Hours</th>
                            <th>Assigned Teacher</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($courses)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-white-50">No courses found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($course['CourseID']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($course['CourseName']); ?></td>
                                    <td><?php echo htmlspecialchars($course['CreditHours']); ?></td>
                                    <td>
                                        <?php if ($course['TeacherName']): ?>
                                            <?php echo htmlspecialchars($course['TeacherName']); ?>
                                        <?php else: ?>
                                            <span class="text-white-50 fst-italic">Not Assigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_course.php?id=<?php echo htmlspecialchars($course['CourseID']); ?>" class="btn btn-sm btn-outline-light">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="handle_course_delete.php?id=<?php echo htmlspecialchars($course['CourseID']); ?>" 
                                           class="btn btn-sm btn-outline-danger ms-1 delete-link"
                                           data-item-name="Course <?php echo htmlspecialchars($course['CourseID']); ?>">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>