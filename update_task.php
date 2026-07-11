<?php

session_start();

include("config/db.php");

$id = $_POST['task_id'];

$employee = $_POST['employee_name'];

$title = $_POST['task_title'];

$completed = $_POST['completed'];

$sql = "UPDATE tasks SET

employee_name='$employee',

task_title='$title',

completed='$completed'

WHERE task_id='$id'";

mysqli_query($conn,$sql);

header("Location:dashboard.php");

exit();

?>