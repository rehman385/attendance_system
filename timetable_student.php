<?php
// STEP 1: Includes and Security
require_once 'db.php';
require_once 'layout_header.php'; // Includes check_auth()
check_auth('Student'); // Only students see this

// STEP 2: Fetch Timetable Data
$stmt = $pdo->query("
    SELECT T.DayOfWeek, T.StartTime, T.EndTime, T.Location, C.CourseID, C.CourseName
    FROM Timetable AS T
    JOIN Courses AS C ON T.CourseID = C.CourseID
    ORDER BY FIELD(T.DayOfWeek, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), T.StartTime
");
$schedule = $stmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_ASSOC); // Group by DayOfWeek
?>

<title>My Weekly Timetable</title>

<div class="page-header">
    <h1>My Weekly Timetable</h1>
    <p>Your class schedule for the week.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">
            <?php if (empty($schedule)): ?>
                <p class="text-white-50">The timetable has not been published yet.</p>
            <?php else: ?>
                <?php foreach ($schedule as $day => $classes): ?>
                    <h4 class="mt-4 mb-3"><?php echo htmlspecialchars($day); ?></h4>
                    <div class="table-responsive">
                        <table class="table table-sm"> <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Course ID</th>
                                    <th>Course Name</th>
                                    <th>Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($classes as $class): ?>
                                    <tr>
                                        <td><?php echo date("g:i A", strtotime($class['StartTime'])); ?> - <?php echo date("g:i A", strtotime($class['EndTime'])); ?></td>
                                        <td><?php echo htmlspecialchars($class['CourseID']); ?></td>
                                        <td><?php echo htmlspecialchars($class['CourseName']); ?></td>
                                        <td><?php echo htmlspecialchars($class['Location'] ?? 'N/A'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <a href="<?php echo $dashboard_url; ?>" class="btn btn-outline-light mt-4"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
        </div> </div> </div> <?php require_once 'layout_footer.php'; ?>