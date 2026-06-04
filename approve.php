<?php
include 'db.php';

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = intval($_GET['id']); // 🔐 security

// Get student data
$result = mysqli_query($conn, "SELECT * FROM student_registration WHERE id=$id");

if(mysqli_num_rows($result) == 0){
    die("User not found");
}

$data = mysqli_fetch_assoc($result);

$name = $data['name'];
$phone = $data['phone'];
$plan = $data['plan'];

// ===== EXPIRY LOGIC =====
$today = date("Y-m-d");

// If already has expiry → extend, else new
if(!empty($data['expiry_date']) && $data['expiry_date'] >= $today){
    $new_expiry = date("Y-m-d", strtotime($data['expiry_date'] . " +30 days"));
} else {
    $new_expiry = date("Y-m-d", strtotime($today . " +30 days"));
}

// ===== UPDATE =====
$update = mysqli_query($conn, "
    UPDATE student_registration
    SET status='Approved', expiry_date='$new_expiry' 
    WHERE id=$id
");

if(!$update){
    die("Error: " . mysqli_error($conn));
}

// ===== WHATSAPP MESSAGE =====
$msg = " Hello $name,\n\nYour registration has been approved!\n\nPlan: ₹$plan\nYou now have access to the library via the Spintly App\nSteps to follow:\n1. Download the Spintly app from Play Store/App Store\n2. Turn ON Bluetooth and Location\n3. Go near main gate\n4. Tap on main Gate\n5. Push the door\n\n Enjoy your study time \n\n– Swami Vivekananda Library";
$msg = urlencode($msg);

echo "<script>
window.open('https://wa.me/91$phone?text=$msg', '_blank');
window.location='admin.php';
</script>";
?>