<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$plan = $_POST['plan'];
$address = $_POST['address'];

mysqli_query($conn, "UPDATE student_registration SET 
name='$name',
phone='$phone',
email='$email',
plan='$plan',
address='$address'
WHERE id=$id");

header("Location: admin.php");
?>