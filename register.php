<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$plan = $_POST['plan'];
$address = $_POST['address'];

/* 🔐 PHONE VALIDATION */
if(!preg_match('/^[6-9][0-9]{9}$/', $phone)){
    echo "<script>alert('Invalid Mobile Number');window.location.href='index.php';</script>";
    exit();
}

/* 🚫 DUPLICATE CHECK */
$check = mysqli_query($conn, "SELECT * FROM student_registration WHERE phone='$phone' ORDER BY id DESC LIMIT 1");

if(mysqli_num_rows($check) > 0){

    $user = mysqli_fetch_assoc($check);

    // 🔥 NORMALIZE
    $status = strtolower(trim($user['status']));

    if($status == "approved"){
        echo "<script>alert('✅ You are already an active member'); window.location='index.php';</script>";
        exit();
    }

    if($status == "pending"){
        echo "<script>alert('⏳ Your request is already pending'); window.location='index.php';</script>";
        exit();
    }

    if($status == "rejected"){
        // ✅ ALLOW RE-REGISTER
        // (do nothing, continue insert)
    }
}

/* 💺 SEAT LIMIT */
$maxSeats = 100;
$countQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM student_registration");
$data = mysqli_fetch_assoc($countQuery);

if($data['total'] >= $maxSeats){
    echo "<script>alert('Seats Full');window.location.href='index.php';</script>";
    exit();
}

/* 📸 FILE UPLOAD */
$payment = $_FILES['payment']['name'];
$tmp = $_FILES['payment']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$payment);

/* 💾 INSERT */
$registration = 100;
$security = 1000;

$sql = "INSERT INTO student_registration
(name, phone, email, plan, address, payment_proof, registration_fee, security_deposit, status)
VALUES 
('$name','$phone','$email','$plan','$address','$payment','$registration','$security','Pending')";

$result = mysqli_query($conn,$sql);

if($result){

$total = $plan + 1100;

$msg = "📥 New Registration Request%0A%0A"
     . "👤 Name: $name%0A"
     . "📱 Phone: $phone%0A"
     . "📧 Email: $email%0A"
     . "📦 Plan: ₹$plan%0A"
     . "📝 Registration: ₹100%0A"
     . "🔐 Security: ₹1000%0A"
     . "💰 Total: ₹$total%0A"
     . "📌 Status: Pending";
echo "<script>
alert('Request sent! Continue to WhatsApp');
window.location.href='https://wa.me/918767532454?text=$msg';
</script>";
}
else{
    echo "Error: " . mysqli_error($conn);
}

}
?>