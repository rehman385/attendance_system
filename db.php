<?php
// Start the session at the very top. MUST BE ON LINE 1.
session_start();

/**
 * Security check function.
 * Pass the role (or an array of roles) that is allowed to see the page.
 */
function check_auth($allowed_roles) {
    // 1. Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?error=notloggedin");
        exit;
    }

    // 2. Check if user has the correct role
    $user_role = $_SESSION['role'];
    if (is_array($allowed_roles)) {
        // If multiple roles are allowed
        if (!in_array($user_role, $allowed_roles)) {
            session_destroy();
            header("Location: index.php?error=unauthorized");
            exit;
        }
    } else {
        // If only one role is allowed
        if ($user_role !== $allowed_roles) {
            session_destroy();
            header("Location: index.php?error=unauthorized");
            exit;
        }
    }
}


/*
 * Database Connection File (PDO Version)
 */

// --- DEFINE CONNECTION VARIABLES ---
$host = 'localhost';
$db   = 'ams_db';
$user = 'root';
$pass = ''; // XAMPP default password is blank
$charset = 'utf8mb4';

// --- CREATE DSN STRING ---
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// --- SET PDO OPTIONS ---
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // Fetch as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,           // Use real prepared statements
];
// --- END VARIABLE DEFINITIONS ---


// --- ATTEMPT CONNECTION ---
try {
     // Create the PDO connection object using the variables defined above
     $pdo = new PDO($dsn, $user, $pass, $options);

} catch (\PDOException $e) {
     // Stop the script and show a more user-friendly error
     // In a real application, you would log the detailed error ($e->getMessage())
     // and show a generic message to the user.
     die("Database connection failed: " . $e->getMessage()); // Use die() for critical errors like DB connection
}
// --- CONNECTION ESTABLISHED ---

?>