<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO feedback (name, phone, message, rating)
            VALUES ('$name','$phone','$message','$rating')";

    if(mysqli_query($conn, $sql)){

        // WhatsApp message (optional)
        $msg = "📝 New Feedback%0A%0A"
             . "👤 Name: $name%0A"
             . "📱 Phone: $phone%0A"
             . "⭐ Rating: $rating%0A"
             . "💬 Message: $message";

        echo "<script>
        alert('Thank you for feedback!');
        window.location.href='https://wa.me/918767532454?text=$msg';
        </script>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!-- SHOW FEEDBACK -->
<section class="p-5">
  <div class="container">
    <h2 class="text-center mb-4">What Students Say</h2>

    <div class="row">
    <?php
    include 'db.php';
    $res = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC LIMIT 6");

    while($row = mysqli_fetch_assoc($res)){
    ?>
      <div class="col-md-4">
        <div class="card p-3 mb-3">
          <h5><?php echo $row['name']; ?></h5>
          <p>⭐ <?php echo $row['rating']; ?>/5</p>
          <p><?php echo $row['message']; ?></p>
        </div>
      </div>
    <?php } ?>
    </div>

  </div>
</section>