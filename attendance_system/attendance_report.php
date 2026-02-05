<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch all students
$students = mysqli_query($conn, "SELECT * FROM students");

// Fetch attendance for a selected date
$date = $_GET['date'] ?? date('Y-m-d'); // default today
$attendance = mysqli_query($conn, "
    SELECT a.*, s.student_name 
    FROM attendance a 
    JOIN students s ON a.student_id = s.id 
    WHERE a.date='$date'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">


<h2>Attendance Report</h2>
<a href="dashboard.php">Back to Dashboard</a>
<br><br>

<form method="GET" action="">
    <label>Select Date: </label>
    <input type="date" name="date" value="<?php echo $date; ?>">
    <button type="submit">View</button>
</form>

<h3>Report for <?php echo $date; ?></h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Student Name</th>
        <th>Status</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($attendance)) { ?>
    <tr>
        <td><?php echo $row['student_name']; ?></td>
        <td><?php echo ucfirst($row['status']); ?></td>
    </tr>
    <?php } ?>
</table>

</div>
</body>
</html>