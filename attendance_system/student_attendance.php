<?php
include "db.php";

if(isset($_POST['mark_attendance'])){
    $student_name = $_POST['student_name'];
    $date = date('Y-m-d');

    // Check if student exists
    $check_student = mysqli_query($conn, "SELECT * FROM students WHERE student_name='$student_name'");
    if(mysqli_num_rows($check_student) == 0){
        // If student doesn't exist
        mysqli_query($conn, "INSERT INTO students (student_name) VALUES ('$student_name')");
        $student_id = mysqli_insert_id($conn);
    } else {
        $row = mysqli_fetch_assoc($check_student);
        $student_id = $row['id'];
    }

    // Check if attendance already marked today
    $check_attendance = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id='$student_id' AND date='$date'");
    if(mysqli_num_rows($check_attendance) == 0){
        mysqli_query($conn, "INSERT INTO attendance (student_id, date, status) VALUES ('$student_id','$date','present')");
        $success = "Attendance marked successfully!";
    } else {
         $error = "You have already marked your attendance today!";
    }
}
?>

<h2>Student Attendance</h2>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php 
if(isset($success)) echo "<p style='color:green;'>$success</p>";
if(isset($error)) echo "<p style='color:red;'>$error</p>";
?>

<form method="POST">
    <input type="text" name="student_name" placeholder="Enter Your Name" required>
    <button type="submit" name="mark_attendance">Mark Attendance</button>
</form>
