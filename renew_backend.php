<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $plan  = mysqli_real_escape_string($conn, $_POST['plan']);

    // ================= FILE UPLOAD =================
    if(isset($_FILES['payment_proof']) && $_FILES['payment_proof']['name'] != ""){

        $fileName = time() . "_" . basename($_FILES['payment_proof']['name']);
        $tmp = $_FILES['payment_proof']['tmp_name'];
        $path = "uploads/" . $fileName;

        move_uploaded_file($tmp, $path);

    } else {
        echo "<script>alert('Please upload payment proof'); window.history.back();</script>";
        exit();
    }

    // ================= GET LATEST USER =================
    $res = mysqli_query($conn, "SELECT * FROM student_registration WHERE phone='$phone' ORDER BY id DESC LIMIT 1");

    if(mysqli_num_rows($res) == 0){
        echo "<script>alert('User not found. Please register first'); window.location='index.php#register';</script>";
        exit();
    }

    $user = mysqli_fetch_assoc($res);

    // 🚨 BLOCK REJECTED
    if($user['status'] == "Rejected"){
        echo "<script>alert('❌ Your registration was rejected. Please register again.'); window.location='index.php#register';</script>";
        exit();
    }

    // 🚨 BLOCK PENDING
    if($user['status'] == "Pending"){
        echo "<script>alert('⏳ Your registration is still pending approval'); window.location='index.php';</script>";
        exit();
    }

    // 🚨 ONLY ALLOW APPROVED USERS
    if($user['status'] != "Approved"){
        echo "<script>alert('❌ You are not approved'); window.location='index.php#register';</script>";
        exit();
    }

    // 🚨 CHECK EXPIRY
    $today = date("Y-m-d");

    if($user['expiry_date'] >= $today){
        echo "<script>alert('⚠ Your plan is still active. Renewal not needed'); window.location='index.php';</script>";
        exit();
    }

    // ================= INSERT RENEW =================
    $query = "INSERT INTO renewal (name, phone, plan, payment_proof, status)
              VALUES ('$name','$phone','$plan','$fileName','Pending')";

    $result = mysqli_query($conn, $query);

    if($result){

        $id = mysqli_insert_id($conn);

        $msg = urlencode(
            "🔄 Renewal Request\n\n" .
            "🆔 Request ID: $id\n" .
            "👤 Name: $name\n" .
            "📱 Phone: $phone\n" .
            "📦 Plan: ₹$plan\n" .
            "📌 Status: Pending Approval"
        );

        echo "<script>
            alert('✅ Request sent! Redirecting to WhatsApp...');
            setTimeout(function(){
                window.location.href = 'https://wa.me/91{$phone}?text={$msg}';
            }, 1000);
        </script>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>