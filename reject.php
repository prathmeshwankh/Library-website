<?php
include 'db.php';

$id = $_GET['id'];
$phone = $_GET['phone'];
$name = $_GET['name'];

// Update status
mysqli_query($conn, "UPDATE student_registration SET status='Rejected' WHERE id='$id'");

// WhatsApp message
$msg = "❌ Your Request has been Rejected%0A%0A"
     . "👤 Name: $name%0A"
     . "📱 Phone: $phone%0A"
     . "📌 Status: Rejected";

// Redirect to WhatsApp
header("Location: https://wa.me/91$phone?text=$msg");
exit();
?>