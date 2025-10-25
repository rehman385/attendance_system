<?php
// This file will be included by all dashboard pages
require_once 'db.php'; // Includes session_start() and $pdo

if (!function_exists('check_auth')) {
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
}

// Get user info for the navbar
// We must check if the session variables are set *before* trying to use them.
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest';
$role = isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Guest';

// --- LOGIC FOR CONDITIONAL BACK BUTTON ---
$dashboard_url = 'index.php'; // Default fallback if not logged in or role unknown
if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'Admin': $dashboard_url = 'admin_dashboard.php'; break;
        case 'Teacher': $dashboard_url = 'teacher_dashboard.php'; break;
        case 'Student': $dashboard_url = 'student_dashboard.php'; break;
    }
}
// Get the filename of the current script (e.g., "manage_students.php")
$current_page = basename($_SERVER['PHP_SELF']);
// --- END LOGIC ---

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <style>
        /* --- Base Theme (from Login) --- */
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #0f0c29;
            position: relative;
            color: #fff;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }

        .background {
            position: fixed;
            width: 100vw;
            height: 100vh;
            top: 0;
            left: 0;
            background: linear-gradient(45deg, #24243e, #0f0c29, #302b63);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            z-index: -1;
        }

        @keyframes gradient {
            0% { background-position: 0% 50% }
            50% { background-position: 100% 50% }
            100% { background-position: 0% 50% }
        }

        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* --- Gradient Text --- */
        .gradient-text {
            background: linear-gradient(45deg, #ff00ea, #00aaff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .gradient-text-light {
            background: linear-gradient(45deg, #ff80ed, #80d4ff);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
        }

        /* --- Glassmorphism Navbar --- */
        .navbar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .navbar-nav .nav-link.active {
            color: #fff;
        }

        .logout-btn {
            background: linear-gradient(45deg, #d300c5, #0088cc);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            color: white;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }

        /* --- Dashboard Container --- */
        .dashboard-container {
            padding-top: 30px;
            padding-bottom: 30px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .page-header p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* --- Glassmorphism Cards --- */
        .stat-card, .action-card, .info-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 25px;
            height: 100%; /* Make cards in a row the same height */
            transition: all 0.3s ease;
        }

        .stat-card:hover, .action-card:hover, .info-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .stat-card .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .action-card h4 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        .btn-gradient {
            background: linear-gradient(45deg, #ff00ea, #00aaff);
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            color: white;
        }

        /* --- Custom Table --- */
        .table {
            background-color: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }


        .table th {
            color: rgba(255, 255, 255, 0.9);
            border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
            --bs-table-bg: transparent;
        }

        .table td {
            color: rgba(255, 255, 255, 0.8);
            vertical-align: middle;
            --bs-table-bg: transparent;
        }

        .table-hover > tbody > tr:hover > * {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .attendance-p { background-color: rgba(40, 167, 69, 0.3); }
        .attendance-a { background-color: rgba(220, 53, 69, 0.3); }
        .attendance-l { background-color: rgba(255, 193, 7, 0.3); }

        /* Form Input Styles */
        .form-control, .form-select {
            background-color: rgba(255,255,255,0.1) !important;
            color: white !important;
            border-color: rgba(255,255,255,0.2) !important;
        }
        .form-control::placeholder {
             color: rgba(255, 255, 255, 0.5) !important;
         }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255,255,255,0.15) !important;
            box-shadow: 0 0 10px rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.4) !important;
        }
        select.form-select option {
            background: #0f0c29;
            color: white;
        } /* Style dropdown options */

    </style>
</head>
<body>
    <div class="background"></div>
    <div id="particles-js"></div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
             <a class="navbar-brand gradient-text" href="<?php echo $dashboard_url; ?>">
                <i class="fas fa-calendar-check"></i> AMS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                    <?php
                    // Show button only if NOT on the dashboard page and user is logged in
                    if ($dashboard_url !== 'index.php' && $current_page !== basename($dashboard_url)):
                    ?>
                        <li class="nav-item me-3">
                            <a href="<?php echo $dashboard_url; ?>" class="btn btn-sm btn-outline-light">
                                <i class="fas fa-arrow-left me-1"></i> Dashboard
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            Welcome, <strong><?php echo $username; ?></strong> (<?php echo $role; ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="btn logout-btn">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">