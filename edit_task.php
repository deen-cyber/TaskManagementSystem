<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location:index.php");
    exit();
}

include("config/db.php");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM tasks WHERE task_id='$id'");

$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Task</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h1>Edit Task</h1>

<form action="update_task.php" method="POST">

<input
type="hidden"
name="task_id"
value="<?php echo $row['task_id']; ?>">

<label>Employee Name</label>

<input
type="text"
name="employee_name"
value="<?php echo $row['employee_name']; ?>"
required>

<label>Task Title</label>

<select name="task_title">

<option <?php if($row['task_title']=="Coding Assignment") echo "selected"; ?>>Coding Assignment</option>

<option <?php if($row['task_title']=="Documentation") echo "selected"; ?>>Documentation</option>

<option <?php if($row['task_title']=="Testing") echo "selected"; ?>>Testing</option>

<option <?php if($row['task_title']=="Bug Fixing") echo "selected"; ?>>Bug Fixing</option>

<option <?php if($row['task_title']=="Meeting") echo "selected"; ?>>Meeting</option>

</select>

<label>Completed</label>

<select name="completed">

<option value="No" <?php if($row['completed']=="No") echo "selected"; ?>>No</option>

<option value="Yes" <?php if($row['completed']=="Yes") echo "selected"; ?>>Yes</option>

</select>

<button type="submit">

Update Task

</button>

</form>

</div>

</body>

</html>