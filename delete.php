<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM student_registration WHERE id=$id");

header("Location: admin.php");
?>