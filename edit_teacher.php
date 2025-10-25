<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Admin');

// STEP 2: Get Teacher ID from URL
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: manage_teachers.php?error=invalid_id");
    exit;
}
$teacher_id = $_GET['id'];

// STEP 3: Fetch Existing Teacher Data
$stmt = $pdo->prepare("
    SELECT T.FullName, U.Username, U.Email
    FROM Teachers AS T
    JOIN Users AS U ON T.UserID = U.UserID
    WHERE T.TeacherID = ?
");
$stmt->execute([$teacher_id]);
$teacher = $stmt->fetch();

// Redirect if teacher not found
if (!$teacher) {
    header("Location: manage_teachers.php?error=not_found");
    exit;
}
?>

<title>Edit Teacher</title>

<div class="page-header">
    <h1>Edit Teacher: <?php echo htmlspecialchars($teacher['FullName']); ?></h1>
    <p>Update teacher profile and account details.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_teacher_edit.php" method="POST">
                <input type="hidden" name="TeacherID" value="<?php echo $teacher_id; ?>">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger"> Error updating teacher. Please check inputs.</div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="FullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="FullName" name="FullName" value="<?php echo htmlspecialchars($teacher['FullName']); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="Username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="Username" name="Username" value="<?php echo htmlspecialchars($teacher['Username']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="Email" name="Email" value="<?php echo htmlspecialchars($teacher['Email']); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="Password" class="form-label">New Password (Optional)</label>
                    <input type="password" class="form-control" id="Password" name="Password">
                    <div class="form-text text-white-50">Leave blank to keep the current password.</div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update Teacher
                </button>
                <a href="manage_teachers.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>