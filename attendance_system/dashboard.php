<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}


$today = date('Y-m-d');

// Total students
$total_students_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"));
$total_students = $total_students_row['total'] ?? 0;

// Present today
$present_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS present FROM attendance WHERE date = '$today' AND status = 'present'"));
$present_today = $present_row['present'] ?? 0;


$absent_today = $total_students - $present_today;
if ($absent_today < 0) $absent_today = 0;

// Recent attendance entries (latest 10)
$recent = mysqli_query($conn, "
    SELECT a.*, s.student_name 
    FROM attendance a
    JOIN students s ON a.student_id = s.id
    ORDER BY a.created_at DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
    
    .summary { display:flex; gap:12px; justify-content:center; margin-bottom:20px;}
    .box { background:#fff; padding:16px; border-radius:8px; box-shadow:0 0 8px rgba(0,0,0,0.08); width:180px; text-align:center;}
    .actions { text-align:center; margin-bottom:20px;}
    .actions a { margin:0 8px; display:inline-block; padding:8px 12px; background:#007bff; color:#fff; border-radius:6px; text-decoration:none;}
    .small-table { width:80%; margin:0 auto; border-collapse:collapse;}
    .small-table th, .small-table td { border:1px solid #ddd; padding:8px; text-align:left; }
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome</h2>
    <p><a href="logout.php">Logout</a></p>

    <div class="summary">
        <div class="box">
            <h3><?php echo (int)$total_students; ?></h3>
            <p>Total students</p>
        </div>
        <div class="box">
            <h3><?php echo (int)$present_today; ?></h3>
            <p>Present today (<?php echo $today; ?>)</p>
        </div>
        <div class="box">
            <h3><?php echo (int)$absent_today; ?></h3>
            <p>Absent today</p>
        </div>
    </div>

    <div class="actions">
        <a href="add_student.php">Add Student</a>
        <a href="student_attendance.php">Student Self-Attendance</a>
        <a href="attendance_report.php">View Reports</a>
    </div>

    <h3 style="text-align:center;">Recent Attendance</h3>
    <table class="small-table">
        <tr><th>Date</th><th>Student</th><th>Status</th></tr>
        <?php while($r = mysqli_fetch_assoc($recent)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($r['date']); ?></td>
                <td><?php echo htmlspecialchars($r['student_name']); ?></td>
                <td><?php echo htmlspecialchars(ucfirst($r['status'])); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
