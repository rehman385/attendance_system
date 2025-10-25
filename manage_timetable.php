<?php
require_once 'db.php';
require_once 'layout_header.php';
check_auth('Admin');

// Fetch all Timetable Slots with Course Name
$stmt = $pdo->query("
    SELECT
        T.ScheduleID,
        T.DayOfWeek,
        T.StartTime,
        T.EndTime,
        T.Location,
        C.CourseID,
        C.CourseName
    FROM Timetable AS T
    JOIN Courses AS C ON T.CourseID = C.CourseID
    ORDER BY FIELD(T.DayOfWeek, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), T.StartTime
");
$timetable = $stmt->fetchAll();
?>

<title>Manage Timetable</title>

<div class="page-header">
    <h1>Manage Timetable</h1>
    <p>Define the weekly schedule for all courses.</p>
</div>

<div class="row">
    <div class="col-12">
        <div class="info-card">

            <div class="mb-4 d-flex justify-content-between">
                <a href="add_schedule_slot.php" class="btn btn-gradient">
                    <i class="fas fa-plus me-2"></i> Add New Class Slot
                </a>
                 <a href="admin_dashboard.php" class="btn btn-outline-light">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php
                        if ($_GET['success'] == 'slot_added') echo 'Schedule slot added successfully!';
                        if ($_GET['success'] == 'slot_updated') echo 'Schedule slot updated successfully!';
                        if ($_GET['success'] == 'slot_deleted') echo 'Schedule slot deleted successfully!';
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">An error occurred.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Course</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($timetable)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-white-50">No classes scheduled yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($timetable as $slot): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($slot['DayOfWeek']); ?></strong></td>
                                    <td><?php echo date("g:i A", strtotime($slot['StartTime'])) . ' - ' . date("g:i A", strtotime($slot['EndTime'])); ?></td>
                                    <td><?php echo htmlspecialchars($slot['CourseID']) . ' - ' . htmlspecialchars($slot['CourseName']); ?></td>
                                    <td><?php echo htmlspecialchars($slot['Location'] ?? 'N/A'); ?></td>
                                    <td>
                                        <a href="edit_schedule_slot.php?id=<?php echo $slot['ScheduleID']; ?>" class="btn btn-sm btn-outline-light">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="handle_schedule_delete.php?id=<?php echo $slot['ScheduleID']; ?>" 
                                           class="btn btn-sm btn-outline-danger ms-1 delete-link"
                                           data-item-name="slot on <?php echo $slot['DayOfWeek'] . ' (' . $slot['CourseID'] . ')'; ?>">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layout_footer.php'; ?>