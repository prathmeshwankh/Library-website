<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded admin (you can later store in DB)
    if($username == "admin" && $password == "1234"){

        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit();

    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#1E3A8A,#3B82F6);
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
}
.card{
    padding:30px;
    border-radius:15px;
    width:350px;
}
</style>

</head>

<body>

<div class="card">

<h3 class="text-center mb-3">🔐 Admin Login</h3>

<?php if(isset($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="login" class="btn btn-primary w-100">Login</button>

</form>

</div>

</body>
</html>