<?php
include "db.php";

if(isset($_POST['add_student'])){
    $student_name = $_POST['student_name'];

    
    $insert = mysqli_query($conn, "INSERT INTO students (student_name) VALUES ('$student_name')");

    if($insert){
        $success = "Student added successfully!";
    } else {
        $error = "Error adding student!";
    }
}
?>

<h2>Add Student</h2>

<?php 
if(isset($success)) echo "<p style='color:green;'>$success</p>";
if(isset($error)) echo "<p style='color:red;'>$error</p>";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form method="POST">
    <input type="text" name="student_name" placeholder="Enter Student Name" required>
    <button type="submit" name="add_student">Add Student</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</div>
</body>
</html>
