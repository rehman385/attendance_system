<?php
// STEP 1: Include the DB connection and session start
require_once 'db.php';

// STEP 2: Include the security function definition AND run the check
require_once 'layout_header.php'; // Includes check_auth() which is defined in db.php
check_auth('Admin');

// --- Data Fetching ---
// Fetch all students with their corresponding user info (email, username)
$stmt = $pdo->query("
    SELECT
        S.StudentID,
        S.RegistrationNo,
        S.FullName,
        U.Username,
        U.Email,
        U.CreatedAt
    FROM Students AS S
    JOIN Users AS U ON S.UserID = U.UserID
    ORDER BY S.RegistrationNo
");
$students = $stmt->fetchAll();
?>

<title>Manage Students</title>

<div class="page-header">
    <h1>Manage Students</h1>
    <p>Add, edit, or view student details and accounts.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">

            <a href="student_add.php" class="btn btn-gradient mb-4">
                <i class="fas fa-user-plus me-2"></i> Add New Student
            </a>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                        if ($_GET['success'] == 'student_added') echo 'Student added successfully!';
                        if ($_GET['success'] == 'student_updated') echo 'Student updated successfully!';
                        if ($_GET['success'] == 'student_deleted') echo 'Student deleted successfully!';
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                 <div class="alert alert-danger">
                    <?php
                        if ($_GET['error'] == 'duplicate') echo 'Error: A student with that Registration No., Username, or Email already exists.';
                        if ($_GET['error'] == 'delete_failed') echo 'Error: Could not delete student.';
                        if ($_GET['error'] == 'invalid_id' || $_GET['error'] == 'invalid_id_on_edit') echo 'Error: Invalid ID provided.';
                        if ($_GET['error'] == 'not_found') echo 'Error: Student not found.';
                        // Add more specific messages if needed based on errors from handlers
                    ?>
                </div>
            <?php endif; ?>


            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Registration No.</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Registered On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-white-50">No students found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($student['RegistrationNo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['FullName']); ?></td>
                                    <td><?php echo htmlspecialchars($student['Username']); ?></td>
                                    <td><?php echo htmlspecialchars($student['Email']); ?></td>
                                    <td><?php echo date("Y-m-d", strtotime($student['CreatedAt'])); ?></td>
                                    <td>
                                        <a href="edit_student.php?id=<?php echo $student['StudentID']; ?>" class="btn btn-sm btn-outline-light"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="handle_student_delete.php?id=<?php echo $student['StudentID']; ?>"
                                           class="btn btn-sm btn-outline-danger ms-1 delete-link"
                                           data-item-name="<?php echo htmlspecialchars($student['FullName']); ?>">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div> </div> </div> </div> <?php require_once 'layout_footer.php'; ?>