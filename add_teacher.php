<?php
// STEP 1: Include DB connection and Auth functions
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()

// STEP 2: Run the security check
check_auth('Admin');
?>

<title>Add New Teacher</title>

<div class="page-header">
    <h1>Add New Teacher</h1>
    <p>Create a new teacher account and profile.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_teacher_add.php" method="POST">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php
                        switch ($_GET['error']) {
                            case 'duplicate':
                                echo 'Error: A user with that Username or Email already exists.';
                                break;
                            case 'missingfields':
                                echo 'Error: Please fill in all required fields.';
                                break;
                            case 'dberror':
                                echo 'Error: A database error occurred. Please try again.';
                                break;
                            default:
                                echo 'An unexpected error occurred.';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="FullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="FullName" name="FullName" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="Username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="Username" name="Username" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="Email" name="Email" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="Password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="Password" name="Password" required>
                    <div class="form-text text-white-50">Set a temporary password for the teacher.</div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Save Teacher
                </button>
                <a href="manage_teachers.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>