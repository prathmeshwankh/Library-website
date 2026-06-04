<?php
include 'db.php';

$id = $_GET['id'];

// Get data
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM renewals WHERE id=$id"));

$phone = $data['phone'];
$name = $data['name'];

// Update status
mysqli_query($conn, "UPDATE renewals SET status='Rejected' WHERE id=$id");

// Message
$msg = "Hello $name,\n\nYour renewal request has been rejected.\nPlease contact admin.\n\nStudy Point Library";
$msg = urlencode($msg);

// ✅ DIRECT REDIRECT
header("Location: https://wa.me/91$phone?text=$msg");
exit();
?>