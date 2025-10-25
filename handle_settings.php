<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Admin');

// STEP 2: Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: settings.php?error=invalid_request");
    exit;
}

if (empty($_POST['academic_year']) || empty($_POST['current_semester'])) {
    header("Location: settings.php?error=missing_fields");
    exit;
}

// STEP 3: Prepare Data
$settings_to_save = [
    'academic_year' => trim($_POST['academic_year']),
    'current_semester' => trim($_POST['current_semester'])
];

// STEP 4: Save to JSON file
$config_file = 'config.json';
$json_data = json_encode($settings_to_save, JSON_PRETTY_PRINT); // Pretty print for readability

if (file_put_contents($config_file, $json_data) !== false) {
    // Success
    header("Location: settings.php?success=saved");
    exit;
} else {
    // Error writing file
    // Check file permissions if this fails
    header("Location: settings.php?error=file_write");
    exit;
}
?>