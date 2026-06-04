<?php
include 'db.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM student_registration WHERE id=$id"));
?>

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?php echo $data['id']; ?>">

<input type="text" name="name" value="<?php echo $data['name']; ?>">
<input type="text" name="phone" value="<?php echo $data['phone']; ?>">
<input type="text" name="email" value="<?php echo $data['email']; ?>">
<input type="text" name="plan" value="<?php echo $data['plan']; ?>">
<input type="text" name="address" value="<?php echo $data['address']; ?>">

<button type="submit">Update</button>
</form>