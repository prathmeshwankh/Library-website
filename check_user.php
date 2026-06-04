<?php
include 'db.php';

$phone = $_POST['phone'];

$q = mysqli_query($conn, "SELECT * FROM student_registration WHERE phone='$phone'");

if(mysqli_num_rows($q) > 0){
    $data = mysqli_fetch_assoc($q);

    echo json_encode([
        "status" => "found",
        "name" => $data['name'],
        "plan" => $data['plan'],
        "expiry" => $data['expiry_date']
    ]);
}else{
    echo json_encode(["status" => "not_found"]);
}
?>