<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Library Entry Scanner</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#1E3A8A,#3B82F6);
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
    color:white;
}

.card{
    padding:30px;
    border-radius:15px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(10px);
    width:100%;
    max-width:400px;
}

input{
    text-align:center;
}
</style>
</head>

<body>

<div class="card text-center">
    <h3>📱 Library Entry</h3>

    <!-- ⚠ Renewal Warning -->
    <p id="warningText" style="color:yellow;font-size:14px;"></p>

    <input type="tel" id="phone" class="form-control my-3" placeholder="Enter Mobile Number">

    <button onclick="checkEntry()" class="btn btn-success w-100">Check Access</button>

    <div id="result" class="mt-3"></div>
</div>

<script>

// 🔥 SHOW WARNING (1st–10th)
let today = new Date().getDate();

if(today >= 1 && today <= 10){
    document.getElementById("warningText").innerText =
    "⚠ Please renew your membership before 10th to avoid access block.";
}


// 🔍 CHECK ENTRY
function checkEntry(){

    let phone = document.getElementById("phone").value;

    if(phone.length !== 10){
        alert("Enter valid 10-digit number");
        return;
    }

    fetch("check_entry.php", {
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"phone="+phone
    })
    .then(res => res.json())
    .then(data => {

        let result = document.getElementById("result");

        if(data.status === "active"){
            result.innerHTML = "<h5 style='color:lightgreen'>✅ Access Granted</h5>";
        }
        else if(data.status === "expired"){
            result.innerHTML = `
                <h5 style='color:orange'>⚠ Expired - Renew Required</h5>
                <a href='renew.php' class='btn btn-warning mt-2'>Renew Now</a>
            `;
        }
        else{
            result.innerHTML = "<h5 style='color:red'>❌ User Not Found</h5>";
        }

    })
    .catch(err => {
        document.getElementById("result").innerHTML =
        "<h5 style='color:red'>Server Error</h5>";
    });
}

</script>

</body>
</html>