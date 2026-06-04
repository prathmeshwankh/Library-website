<?php
include 'db.php';

$id = $_GET['id'];

// Get renewal request
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM renewal WHERE id=$id"));

$phone = $data['phone'];
$plan = $data['plan'];

// Set expiry → next month 10th
$new_expiry = date("Y-m-7", strtotime("+1 month"));

// Update student
mysqli_query($conn, "UPDATE student_registration 
SET expiry_date='$new_expiry', plan='$plan'
WHERE phone='$phone'");

// Update renewal status
mysqli_query($conn, "UPDATE renewal SET status='Approved' WHERE id=$id");

// WhatsApp message
$msg = "Hello, your renewal is approved successfully.\nPlan:$plan\nExpiry Date: $new_expiry\n\nThank you for choosing our library";
$msg = urlencode($msg);

echo "<script>
window.location.href='https://wa.me/91$phone?text=$msg';
</script>";
?>