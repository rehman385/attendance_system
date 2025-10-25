<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Student');

// Fetch student data using UserID from the session
$stmt = $pdo->prepare("
    SELECT S.FullName, S.RegistrationNo, U.Username, U.Email, U.UserID
    FROM Students AS S
    JOIN Users AS U ON S.UserID = U.UserID
    WHERE U.UserID = ?
");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    echo "<div class='alert alert-danger'>Error: Profile data not found.</div>";
    require_once 'layout_footer.php'; exit;
}
?>

<title>My Profile - Student</title>

<div class="page-header">
    <h1>My Profile</h1>
    <p>View and update your contact information.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">
            
            <form action="handle_profile_edit.php" method="POST">
                <input type="hidden" name="user_type" value="student">
                <input type="hidden" name="user_id" value="<?php echo $student['UserID']; ?>">

                <?php if (isset($_GET['success']) && $_GET['success'] == 'profile_updated'): ?>
                    <div class="alert alert-success">Profile updated successfully!</div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">Error: <?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <h4 class="mb-3 gradient-text-light">Account Details</h4>
                <div class="mb-3">
                    <label for="RegistrationNo" class="form-label">Registration No</label>
                    <input type="text" class="form-control" id="RegistrationNo" name="RegistrationNo" 
                           value="<?php echo htmlspecialchars($student['RegistrationNo']); ?>" readonly disabled>
                    <div class="form-text text-white-50">This field cannot be changed.</div>
                </div>

                <div class="mb-3">
                    <label for="FullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="FullName" name="FullName" 
                           value="<?php echo htmlspecialchars($student['FullName']); ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="Username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="Username" name="Username" 
                               value="<?php echo htmlspecialchars($student['Username']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="Email" name="Email" 
                               value="<?php echo htmlspecialchars($student['Email']); ?>" required>
                    </div>
                </div>
                
                <hr style="border-color: rgba(255,255,255,0.2);">

                <h4 class="mb-3 gradient-text-light">Change Password</h4>
                <div class="mb-3">
                    <label for="NewPassword" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="NewPassword" name="NewPassword">
                    <div class="form-text text-white-50">Leave blank to keep your current password.</div>
                </div>
                
                <div class="mb-3">
                    <label for="ConfirmPassword" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="ConfirmPassword" name="ConfirmPassword">
                </div>

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Update Profile
                </button>
            </form>

        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>