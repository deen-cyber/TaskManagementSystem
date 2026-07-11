<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include("config/db.php");

// Dashboard statistics
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks"));
$completed = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE completed='Yes'"));
$pending = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tasks WHERE completed='No'"));

// Add task
if(isset($_POST['submit'])){
    $employee_name=$_POST['employee_name'];
    $task_title=$_POST['task_title'];
    $completedStatus=$_POST['completed'];
    mysqli_query($conn,"INSERT INTO tasks(employee_name,task_title,completed)
    VALUES('$employee_name','$task_title','$completedStatus')");
    header("Location: dashboard.php");
    exit();
}

// Delete task
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    mysqli_query($conn,"DELETE FROM tasks WHERE task_id='$id'");
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Task Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<a class="logout" href="logout.php">Logout</a>
<h1>Task Management</h1>

<div style="display:flex;justify-content:space-between;margin-bottom:30px;">
<div style="background:#0d6efd;color:#fff;padding:20px;width:30%;text-align:center;border-radius:10px;">
<h2><?php echo $total; ?></h2><p>Total Tasks</p></div>
<div style="background:green;color:#fff;padding:20px;width:30%;text-align:center;border-radius:10px;">
<h2><?php echo $completed; ?></h2><p>Completed</p></div>
<div style="background:red;color:#fff;padding:20px;width:30%;text-align:center;border-radius:10px;">
<h2><?php echo $pending; ?></h2><p>Pending</p></div>
</div>

<form method="POST">
<label>Task ID</label>
<input type="text" value="Auto Generated" readonly>

<label>Employee Name</label>
<input type="text" name="employee_name" required>

<label>Task Title</label>
<select name="task_title">
<option>Coding Assignment</option>
<option>Documentation</option>
<option>Testing</option>
<option>Bug Fixing</option>
<option>Meeting</option>
</select>

<label>Completed</label>
<select name="completed">
<option>No</option>
<option>Yes</option>
</select>

<button type="submit" name="submit">Submit</button>
</form>

<hr>
<h2>Task List</h2>

<table>
<tr>
<th>Task ID</th>
<th>Employee Name</th>
<th>Task Title</th>
<th>Completed</th>
<th>Action</th>
</tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM tasks ORDER BY task_id DESC");
while($row=mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['task_id']; ?></td>
<td><?php echo $row['employee_name']; ?></td>
<td><?php echo $row['task_title']; ?></td>
<td>
<?php
if($row['completed']=="Yes"){
 echo "<span style='color:green;font-weight:bold;'>Completed</span>";
}else{
 echo "<span style='color:red;font-weight:bold;'>Pending</span>";
}
?>
</td>
<td>
<a href="edit_task.php?id=<?php echo $row['task_id']; ?>">Edit</a> |
<a href="dashboard.php?delete=<?php echo $row['task_id']; ?>" onclick="return confirm('Delete this task?');">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
