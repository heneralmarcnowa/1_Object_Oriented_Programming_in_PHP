<?php
require_once 'student.php';
require_once 'attendance.php';

$student = new Student();
$attendance = new Attendance();

$message = '';
$messageType = '';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_student':
                if ($student->createStudent($_POST['name'], $_POST['email'], $_POST['course'])) {
                    $message = "Student created successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error creating student!";
                    $messageType = "error";
                }
                break;
            
            case 'update_student':
                if ($student->updateStudent($_POST['id'], $_POST['name'], $_POST['email'], $_POST['course'])) {
                    $message = "Student updated successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error updating student!";
                    $messageType = "error";
                }
                break;
            
            case 'delete_student':
                if ($student->deleteStudent($_POST['id'])) {
                    $message = "Student deleted successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error deleting student!";
                    $messageType = "error";
                }
                break;
            
            case 'create_attendance':
                if ($attendance->createAttendance($_POST['student_id'], $_POST['date'], $_POST['status'])) {
                    $message = "Attendance recorded successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error recording attendance!";
                    $messageType = "error";
                }
                break;
            
            case 'update_attendance':
                if ($attendance->updateAttendance($_POST['id'], $_POST['student_id'], $_POST['date'], $_POST['status'])) {
                    $message = "Attendance updated successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error updating attendance!";
                    $messageType = "error";
                }
                break;
            
            case 'delete_attendance':
                if ($attendance->deleteAttendance($_POST['id'])) {
                    $message = "Attendance record deleted successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error deleting attendance record!";
                    $messageType = "error";
                }
                break;
        }
        
        // Redirect to prevent form resubmission and clear the message
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=" . urlencode($message) . "&type=" . $messageType);
        exit();
    }
}

// Display message from redirect
if (isset($_GET['msg']) && !empty($_GET['msg'])) {
    $message = $_GET['msg'];
    $messageType = isset($_GET['type']) ? $_GET['type'] : 'success';
}

$students = $student->getStudents();
$attendanceRecords = $attendance->getAttendance();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question 4: Student and Attendance Management</title>
</head>
<body>
    <!-- Student Management Section -->
    <h2>Student Management System</h2>
    
    <!-- Add Student Form -->
    <h3>Add New Student</h3>
    <form method="POST">
        <input type="hidden" name="action" value="create_student">
        <p>
            Name: <input type="text" name="name" required>
            Email: <input type="email" name="email" required>
            Course: <input type="text" name="course" required>
            <input type="submit" value="Add Student">
        </p>
    </form>
    
    <!-- Students List -->
    <h3>Students List</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Date Created</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['name'] ?></td>
            <td><?= $s['email'] ?></td>
            <td><?= $s['course'] ?></td>
            <td><?= $s['date_created'] ?></td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete_student">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <input type="submit" value="Delete" onclick="return confirm('Are you sure?')">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <hr>
    
    <!-- Attendance Management Section -->
    <h2>Attendance Management</h2>
    
    <!-- Add Attendance Form -->
    <h3>Record Attendance</h3>
    <form method="POST">
        <input type="hidden" name="action" value="create_attendance">
        <p>
            Student: 
            <select name="student_id" required>
                <option value="">Select Student</option>
                <?php foreach ($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['name'] ?> (<?= $s['course'] ?>)</option>
                <?php endforeach; ?>
            </select>
            
            Date: <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
            
            Status: 
            <select name="status" required>
                <option value="">Select Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Late">Late</option>
            </select>
            
            <input type="submit" value="Record Attendance">
        </p>
    </form>
    
    <!-- Attendance Records -->
    <h3>Attendance Records</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Course</th>
            <th>Date</th>
            <th>Status</th>
            <th>Time Recorded</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($attendanceRecords as $a): ?>
        <tr>
            <td><?= $a['id'] ?></td>
            <td><?= $a['student_name'] ?></td>
            <td><?= $a['course'] ?></td>
            <td><?= $a['date'] ?></td>
            <td><?= $a['status'] ?></td>
            <td><?= $a['time_recorded'] ?></td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete_attendance">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <input type="submit" value="Delete" onclick="return confirm('Are you sure?')">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <hr>
    
    <!-- Attendance Statistics -->
    <h3>Attendance Statistics</h3>
    <?php foreach ($students as $s): ?>
        <?php $stats = $attendance->getAttendanceStats($s['id']); ?>
        <?php if ($stats['total_records'] > 0): ?>
        <p>
            <strong><?= $s['name'] ?></strong> - 
            Total: <?= $stats['total_records'] ?>, 
            Present: <?= $stats['present_count'] ?>, 
            Absent: <?= $stats['absent_count'] ?>, 
            Late: <?= $stats['late_count'] ?>
        </p>
        <?php endif; ?>
    <?php endforeach; ?>
    
</body>
</html>
