<?php
include 'db.php';
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* ================= DASHBOARD ================= */

// Total Students
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM student_registration"))['total'];

// Active Users
$today = date("Y-m-d");
$active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM student_registration WHERE expiry_date >= '$today'"))['total'];

// Expired Users
$expired = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM student_registration WHERE expiry_date < '$today'"))['total'];

// Monthly Revenue
$month = date("m");
$year = date("Y");

$revenue = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(plan + registration_fee + security_deposit) as total 
 FROM student_registration
 WHERE MONTH(created_at)='$month' AND YEAR(created_at)='$year'"
))['total'];

if(!$revenue) $revenue = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#F1F5F9;
}
.card{
    border-radius:15px;
}
.badge{
    font-size:14px;
}
</style>

</head>
<body>

<div class="container mt-4">

<h2 class="text-center mb-4">📊 Admin Dashboard</h2>

<!-- ================= DASHBOARD ================= -->
<div class="row text-center mb-4">

    <div class="col-md-3 col-6 mb-3">
        <div class="card p-3 bg-primary text-white">
            <h6>Total Students</h6>
            <h3><?php echo $total; ?></h3>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-3">
        <div class="card p-3 bg-success text-white">
            <h6>Active Users</h6>
            <h3><?php echo $active; ?></h3>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-3">
        <div class="card p-3 bg-warning text-dark">
            <h6>Expired</h6>
            <h3><?php echo $expired; ?></h3>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-3">
        <div class="card p-3 bg-dark text-white">
            <h6>Monthly Revenue</h6>
            <h3>₹<?php echo $revenue; ?></h3>
        </div>
    </div>

</div>

<!-- ================= REMINDER BUTTON ================= -->
<div class="text-end mb-3">
    <a href="send_reminder.php" class="btn btn-success">📢 Send Renewal Reminder</a>
</div>


<div class="mb-3">
  <label for="statusFilter" class="form-label"><b>Filter by Status</b></label>
  <select id="statusFilter" class="form-select" onchange="applyFilter()">
    <option value="all">All</option>
    <option value="Pending">Pending</option>
    <option value="Approved">Approved</option>
    <option value="Rejected">Rejected</option>
  </select>
</div>




<!-- ================= STUDENTS ================= -->
<div class="card p-3 mb-4">
<h4>📥 Registration Requests</h4>

<div class="table-responsive">
<table class="table table-bordered table-hover mt-3">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Plan</th>
<th>Payment</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$result = mysqli_query($conn, "SELECT * FROM student_registration ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>₹<?php echo $row['plan']; ?></td>

<td>
<a href="uploads/<?php echo $row['payment_proof']; ?>" target="_blank">View</a>
</td>

<td>
<span class="badge bg-<?php echo ($row['status']=="Approved") ? "success" : (($row['status']=="Rejected") ? "danger" : "warning"); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td>

<?php if($row['status'] == "Pending"){ ?>

<a href="approve.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>

<a href="reject.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Reject</a>

<?php } else { echo "—"; } ?>

</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>
</div>

<!-- ================= RENEW REQUESTS ================= -->
<div class="card p-3">
<h4>🔄 Renewal Requests</h4>

<div class="table-responsive">
<table class="table table-bordered table-hover mt-3">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Plan</th>
<th>Payment</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$renew = mysqli_query($conn, "SELECT * FROM renewal ORDER BY id DESC");

while($r = mysqli_fetch_assoc($renew)){
?>

<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['phone']; ?></td>
<td>₹<?php echo $r['plan']; ?></td>

<td>
<a href="uploads/<?php echo $r['payment_proof']; ?>" target="_blank">View</a>
</td>

<td>
<span class="badge bg-<?php echo ($r['status']=="Approved") ? "success" : (($r['status']=="Rejected") ? "danger" : "warning"); ?>">
<?php echo $r['status']; ?>
</span>
</td>

<td>

<?php if($r['status'] == "Pending"){ ?>

<a href="approve_renew.php?id=<?php echo $r['id']; ?>" class="btn btn-success btn-sm">Approve</a>

<a href="reject_renew.php?id=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm">Reject</a>

<?php } else { echo "—"; } ?>

</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>
</div>

</div>
<script>
function applyFilter() {
    let filter = document.getElementById("statusFilter").value;
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {
        let statusCell = row.querySelector("td:nth-child(6)");
        let status = statusCell.innerText.trim();

        if (filter === "all" || status === filter) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}
</script>
</body>
</html>