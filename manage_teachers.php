<?php
// STEP 1: Include the DB connection and session start
require_once 'db.php';

// STEP 2: Include the security function definition AND run the check
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Admin');

// --- Data Fetching ---
// Fetch all teachers with their corresponding user info
$stmt = $pdo->query("
    SELECT
        T.TeacherID,
        T.FullName,
        U.Username,
        U.Email,
        U.CreatedAt
    FROM Teachers AS T
    JOIN Users AS U ON T.UserID = U.UserID
    ORDER BY T.FullName
");
$teachers = $stmt->fetchAll();
?>

<title>Manage Teachers</title>

<div class="page-header">
    <h1>Manage Teachers</h1>
    <p>Add, edit, or view teacher accounts.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">

            <a href="add_teacher.php" class="btn btn-gradient mb-4">
                <i class="fas fa-user-plus me-2"></i> Add New Teacher
            </a>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                        if ($_GET['success'] == 'teacher_added') echo 'Teacher added successfully!';
                        if ($_GET['success'] == 'teacher_updated') echo 'Teacher updated successfully!';
                        if ($_GET['success'] == 'teacher_deleted') echo 'Teacher deleted successfully!'; // Added delete success
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php
                        if ($_GET['error'] == 'duplicate') echo 'Error: A teacher with that Username or Email already exists.';
                        if ($_GET['error'] == 'delete_failed') echo 'Error: Could not delete teacher.'; // Added delete error
                        if ($_GET['error'] == 'invalid_id') echo 'Error: Invalid ID provided.';
                        if ($_GET['error'] == 'not_found') echo 'Error: Teacher not found.';
                    ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Joined On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($teachers)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-white-50">No teachers found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($teacher['FullName']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($teacher['Username']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['Email']); ?></td>
                                    <td><?php echo date("Y-m-d", strtotime($teacher['CreatedAt'])); ?></td>
                                    <td>
                                        <a href="edit_teacher.php?id=<?php echo $teacher['TeacherID']; ?>" class="btn btn-sm btn-outline-light"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="handle_teacher_delete.php?id=<?php echo $teacher['TeacherID']; ?>"
                                           class="btn btn-sm btn-outline-danger ms-1 delete-link"
                                           data-item-name="<?php echo htmlspecialchars($teacher['FullName']); ?>">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div> </div> </div> </div> <?php require_once 'layout_footer.php'; ?>