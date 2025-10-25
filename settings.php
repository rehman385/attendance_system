<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Admin');

// STEP 2: Load Current Settings
$config_file = 'config.json';
$current_settings = [
    'academic_year' => '2024-2025', // Default
    'current_semester' => 'Spring' // Default
];

if (file_exists($config_file)) {
    $json_data = file_get_contents($config_file);
    $loaded_settings = json_decode($json_data, true);
    if ($loaded_settings) {
        // Merge loaded settings with defaults to ensure all keys exist
        $current_settings = array_merge($current_settings, $loaded_settings);
    }
}
?>

<title>System Settings</title>

<div class="page-header">
    <h1>System Settings</h1>
    <p>Configure global parameters for the AMS.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="info-card">
            <h4 class="mb-4">General Settings</h4>

            <form action="handle_settings.php" method="POST">

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Settings saved successfully!</div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?php echo ($_GET['error'] == 'file_write') ? 'Error: Could not save settings file.' : 'An unexpected error occurred.'; ?>
                    </div>
                <?php endif; ?>


                <div class="mb-3">
                    <label for="academic_year" class="form-label">Academic Year</label>
                    <input type="text" class="form-control" id="academic_year" name="academic_year"
                           value="<?php echo htmlspecialchars($current_settings['academic_year']); ?>"
                           placeholder="e.g., 2024-2025" required>
                    <div class="form-text text-white-50">The current academic year for records.</div>
                </div>

                <div class="mb-3">
                    <label for="current_semester" class="form-label">Current Semester</label>
                    <select class="form-select" id="current_semester" name="current_semester" required style="background-color: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.2);">
                        <option value="Spring" <?php echo ($current_settings['current_semester'] == 'Spring') ? 'selected' : ''; ?>>Spring</option>
                        <option value="Fall" <?php echo ($current_settings['current_semester'] == 'Fall') ? 'selected' : ''; ?>>Fall</option>
                        </select>
                     <div class="form-text text-white-50">The active semester.</div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.2);">

                <button type="submit" class="btn btn-gradient">
                    <i class="fas fa-save me-2"></i> Save Settings
                </button>
                 <a href="admin_dashboard.php" class="btn btn-outline-light ms-2">Back to Dashboard</a>

            </form>

        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>