<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Renew Membership</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Library</a>

    <div class="ms-auto">
      <a href="index.php" class="btn btn-light btn-sm">⬅ Back</a>
    </div>
  </div>
</nav>

<!-- RENEW SECTION -->
<section class="renew-page">

  <div class="container d-flex justify-content-center">
    <div class="renew-card">

      <h2 class="text-center mb-4">🔄 Renew Subscription</h2>

      <form action="renew_backend.php" method="POST" enctype="multipart/form-data" onsubmit="return validateRenew()">

        <!-- PHONE -->
        <input type="tel" name="phone" id="rphone" class="form-control mb-3"
        placeholder="Enter Mobile Number" required>

        <!-- CHECK BUTTON -->
        <button type="button" onclick="checkUser()" class="btn btn-info w-100 mb-3">
          Check Details
        </button>

        <!-- USER DETAILS -->
        <div id="userBox" style="display:none;">

          <!-- NAME -->
          <input type="text" name="name" id="rname" class="form-control mb-3" readonly>

          <!-- STATUS -->
          <p id="statusText"></p>

          <!-- PLAN -->
          <select name="plan" id="rplan" class="form-control mb-3" onchange="updateRenewPayment()" required>
            <option value="">Select Plan</option>
            <option value="700">Non-AC non-reserved(₹700)</option>
            <option value="800">Non-AC reserved(₹800)</option>

            <option value="800">Platinum1 non-reserved(₹800)</option>
            <option value="900">Platinum1 reserved(₹900)</option>

            <option value="900">Platinum2 non-reserved(₹900)</option>
            <option value="1000">Platinum2 reserved(₹1000)</option>

            <option value="1000">Achievers non-reserved (₹1000)</option>
            <option value="1200">Achievers reserved (₹1200)</option>

            <option value="1200">AC Hall non-reserved(₹1200)</option>
            <option value="1300">AC Hall reserved(₹1300)</option>
          </select>

          <!-- AMOUNT -->
          <p id="renewAmount"></p>

          <!-- PAYMENT BOX -->
          <div id="renewPaymentBox" style="display:none;" class="text-center mb-3">
            <h5>Scan & Pay</h5>
            <img src="paymentss.jpeg" width="200">
            <p id="renewUpi"></p>
          </div>

          <!-- PAYMENT PROOF -->
          <input type="file" name="payment_proof" class="form-control mb-3" required>

          <!-- SUBMIT -->
          <button type="submit" class="btn btn-success w-100">
            Submit Renewal
          </button>

        </div>

      </form>

    </div>
  </div>

</section>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>