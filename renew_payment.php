<?php
include 'db.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$plan = $_POST['plan'];
$payment_id = $_POST['payment_id'];

// SET NEW EXPIRY (30 days)
$expiry = date('Y-m-d', strtotime('+30 days'));

mysqli_query($conn,"UPDATE students 
SET plan='$plan', expiry_date='$expiry'
WHERE phone='$phone'");

// SAVE HISTORY
mysqli_query($conn,"INSERT INTO renewals(name,phone,plan,payment_id,status)
VALUES('$name','$phone','$plan','$payment_id','Paid')");

echo "success";
?>