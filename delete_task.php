<?php

session_start();

include("config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM tasks WHERE task_id='$id'";

mysqli_query($conn,$sql);

header("Location: dashboard.php");

?>