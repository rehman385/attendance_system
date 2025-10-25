<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Admin');

// STEP 2: Get Student ID from URL
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    // Redirect if ID is missing or invalid
    header("Location: manage_students.php?error=invalid_id");
    exit;
}
$student_id = $_GET['id'];

// STEP 3: Fetch Existing Student Data
$stmt = $pdo->prepare("
    SELECT S.FullName, S.RegistrationNo, U.Username, U.Email
    FROM Students AS S
    JOIN Users AS U ON S.UserID = U.UserID
    WHERE S.StudentID = ?
");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

// Redirect if student not found
if (!$student) {
    header("Location: manage_students.php?error=not_found");
    exit;
}
?>

<title>Edit Student</title>

<div class="page-header">
    <h1>Edit Student: <?php echo htmlspecialchars($student['FullName']); ?></h1>
    <p>Update student profile and account details.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_student_edit.php" method="POST">
                <input type="hidden" name="StudentID" value="<?php echo $student_id; ?>">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php
                        switch ($_GET['error']) {
                            case 'duplicate': echo 'Error: Username or Email already exists for another user.'; break;
                            case 'missingfields': echo 'Error: Please fill in all required fields.'; break;
                            default: echo 'An unexpected error occurred.';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="FullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="FullName" name="FullName" value="<?php echo htmlspecialchars($student['FullName']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="RegistrationNo" class="form-label">Registration No</label>
                    <input type="text" class="form-control" id="RegistrationNo" name="RegistrationNo" value="<?php echo htmlspecialchars($student['RegistrationNo']); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="Username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="Username" name="Username" value="<?php echo htmlspecialchars($student['Username']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="Email" name="Email" value="<?php echo htmlspecialchars($student['Email']); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="Password" class="form-label">New Password (Optional)</label>
                    <input type="password" class="form-control" id="Password" name="Password">
                    <div class="form-text text-white-50">Leave blank to keep the current password.</div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update Student
                </button>
                <a href="manage_students.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>