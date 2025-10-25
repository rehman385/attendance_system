<?php
// STEP 1: Include DB connection and Auth functions
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()

// STEP 2: Run the security check
check_auth('Admin');
?>

<title>Add New Student</title>

<div class="page-header">
    <h1>Add New Student</h1>
    <p>Create a new student account and profile.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">

            <form action="handle_student_add.php" method="POST">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php
                        switch ($_GET['error']) {
                            case 'duplicate':
                                echo 'Error: A user with that Registration No, Username, or Email already exists.';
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

                <div class="mb-3">
                    <label for="RegistrationNo" class="form-label">Registration No</label>
                    <input type="text" class="form-control" id="RegistrationNo" name="RegistrationNo" placeholder="e.g., 2K24-CS-68" required>
                    <div class="form-text text-white-50">This will be used to generate the username and email.</div>
                </div>

                <div class="mb-3">
                    <label for="Password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="Password" name="Password" required>
                    <div class="form-text text-white-50">Set a temporary password for the student.</div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Save Student
                </button>
                <a href="manage_students.php" class="btn btn-outline-light ms-2">Cancel</a>
            </form>

        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>