<?php
include 'db.php';

$phone = $_POST['phone'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM student_registration WHERE phone='$phone'"));

if($data){

    if($data['status'] == "Rejected"){
        echo json_encode([
            "status" => "rejected"
        ]);
    }
    else if($data['expiry_date'] < date("Y-m-d")){
        echo json_encode([
            "status" => "expired"
        ]);
    }
    else{
        echo json_encode([
            "status" => "active"
        ]);
    }

}else{
    echo json_encode([
        "status" => "not_found"
    ]);
}
?>