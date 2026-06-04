// ================= REGISTER =================
function validateForm(){

    let name = document.getElementById("name").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let email = document.getElementById("email").value.trim();
    let plan = document.getElementById("plan").value;

    if(name === "" || phone === ""){
        alert("Please fill all required fields");
        return false;
    }

    if(email === ""){
        alert("Please enter your Email address");
        return false;
    }

    if(plan === ""){
        alert("Please select a plan");
        return false;
    }

    if(phone.length !== 10 || isNaN(phone)){
        alert("Enter valid 10-digit phone number");
        return false;
    }

    if(document.getElementById("paymentBox").style.display === "none"){
        alert("Please select plan and complete payment first");
        return false;
    }

    alert("Payment submitted successfully! Waiting for admin approval.");
    return true;
}


// ================= REGISTER PAYMENT =================
function updatePayment(){

    let plan = parseInt(document.getElementById("plan").value);

    if(!plan){
        document.getElementById("paymentBox").style.display = "none";
        return;
    }

    let registration = 100;
    let security = 1000;

    let total = plan + registration + security;

    document.getElementById("paymentBox").style.display = "block";

    document.getElementById("amountText").innerText =
        "Plan: ₹" + plan +
        " + Registration: ₹100 + Security: ₹1000 = Total: ₹" + total;

    document.getElementById("upiText").innerText =
        "UPI: anushkanagpure815@okaxis | ₹" + total;
}


// ================= RENEW (UPI VERSION) =================
function updateRenewPayment(){

    let plan = document.getElementById("rplan").value;

    if(plan === ""){
        document.getElementById("renewPaymentBox").style.display = "none";
        document.getElementById("renewAmount").innerText = "";
        document.getElementById("renewUpi").innerText = "";
        return;
    }

    document.getElementById("renewPaymentBox").style.display = "block";

    document.getElementById("renewAmount").innerText =
        "💰 Renew Amount: ₹" + plan;

    document.getElementById("renewUpi").innerText =
        "UPI: anushkanagpure815@okaxis | ₹" + plan;
}


// ================= VALIDATE RENEW =================
function validateRenew(){

    let name = document.getElementById("rname").value.trim();
    let phone = document.getElementById("rphone").value.trim();
    let plan = document.getElementById("rplan").value;

    if(name === "" || phone === "" || plan === ""){
        alert("Please fill all fields");
        return false;
    }

    if(phone.length !== 10 || isNaN(phone)){
        alert("Enter valid 10-digit phone number");
        return false;
    }

    if(document.getElementById("renewPaymentBox").style.display === "none"){
        alert("Please select plan and pay first");
        return false;
    }

    alert("Renewal request sent! Wait for admin approval.");
    return true;
}


// ================= CHECK USER (SMART FEATURE) =================
function checkUser(){

    let phone = document.getElementById("rphone").value.trim();

    if(phone === "" || phone.length !== 10){
        alert("Enter valid phone number");
        return;
    }

    fetch("check_user.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "phone=" + phone
    })
    .then(res => res.json())
    .then(data => {

        let userBox = document.getElementById("userBox");
        let statusText = document.getElementById("statusText");

        if(data.status === "not_found"){
            alert("User not found! Please register first.");
            userBox.style.display = "none";
            return;
        }

        // show user
        userBox.style.display = "block";
        document.getElementById("rname").value = data.name;

        // save status globally
        window.userStatus = data.status;

        // 🚨 HANDLE STATUS PROPERLY
        if(data.status === "rejected"){
            statusText.innerHTML = "<span style='color:red'>❌ Rejected - Register Again</span>";
        }
        else if(data.status === "pending"){
            statusText.innerHTML = "<span style='color:orange'>⏳ Waiting for Approval</span>";
        }
        else if(data.status === "active"){
            statusText.innerHTML = "<span style='color:lime'>✅ Active</span>";
        }
        else if(data.status === "expired"){
            statusText.innerHTML = "<span style='color:orange'>⚠ Expired - Renewal Allowed</span>";
        }

    })
    .catch(err => {
        console.log(err);
        alert("Server error!");
    });
}