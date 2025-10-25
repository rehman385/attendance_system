<?php
require_once 'db.php'; // Includes session_start() and $pdo

header('Content-Type: application/json');
$response = ['success' => false, 'message' => 'An error occurred.'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}

// This variable now holds EITHER a username OR an email
$login_identifier = $_POST['username'] ?? ''; 
$password = $_POST['password'] ?? '';

if (empty($login_identifier) || empty($password)) {
    $response['message'] = 'Username/Email and password are required.';
    echo json_encode($response);
    exit;
}

try {
    // --- FEATURE 1: Login by Username or Email ---
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE Username = ? OR Email = ?");
    
    // We pass the same variable to both question marks
    $stmt->execute([$login_identifier, $login_identifier]);
    $user = $stmt->fetch();

    // Check if user exists and password is correct
    if ($user && password_verify($password, $user['PasswordHash'])) {
        
        session_regenerate_id(true);

        // Set session variables
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['username'] = $user['Username'];
        $_SESSION['role'] = $user['Role'];

        $response['success'] = true;
        $response['message'] = 'Login successful!';

        // --- FEATURE 2: Role-Based Redirect ---
        // This is the logic that was missing from your file
        $role = $user['Role'];
        switch ($role) {
            case 'Admin':
                $response['redirect'] = 'admin_dashboard.php';
                break;
            case 'Teacher':
                $response['redirect'] = 'teacher_dashboard.php';
                break;
            case 'Student':
                $response['redirect'] = 'student_dashboard.php';
                break;
            default:
                // Fallback in case role is not set
                $response['redirect'] = 'index.php?error=unknownrole'; 
                break;
        }

    } else {
        // Invalid username, email, or password
        $response['message'] = 'Invalid credentials.';
    }

} catch (PDOException $e) {
    $response['message'] = 'Database error. Please contact admin.';
    // You should log the error: error_log($e->getMessage());
}

// Send the final JSON response
echo json_encode($response);
?>