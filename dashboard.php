<?php
// Start the session at the very top. MUST BE ON LINE 1.
session_start(); 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // Send back to index.php
    exit;
}

// Get user info from session
$username = htmlspecialchars($_SESSION['username']);
$role = htmlspecialchars($_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container card p-4">
        <h1 class="mb-3">Welcome, <?php echo $username; ?>!</h1>
        <p>Your role is: <strong><?php echo $role; ?></strong></p>
        <p>You are logged in without a database.</p>
        <a href="logout.php" class="btn btn-danger" style="width: 150px;">Logout</a>
    </div>
</body>
</html>