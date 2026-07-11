<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include("config/db.php");

$employee_name = $_POST['employee_name'];
$task_title = $_POST['task_title'];
$completed = $_POST['completed'];

$sql = "INSERT INTO tasks(employee_name, task_title, completed)
VALUES('$employee_name','$task_title','$completed')";

if (mysqli_query($conn, $sql)) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>