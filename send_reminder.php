<?php
include 'db.php';

// Get all active users
$result = mysqli_query($conn, "SELECT name, phone FROM student_registration");

while($row = mysqli_fetch_assoc($result)){

    $name = $row['name'];
    $phone = $row['phone'];

    $msg = "Hello $name,\n\n📅 Reminder:\nPlease renew your library membership before 10th to continue access.\n\nStudy Point Library";

    $msg = urlencode($msg);

    echo "<a href='https://wa.me/91$phone?text=$msg' target='_blank'>Send to $name</a><br>";
}
?>