<?php 
include 'connection.php';

session_start();

$error = "";
$username = "";
$user_id = $_SESSION['affiliate_user_id'] ?? null; // Assuming user ID is stored in the session

function generateReferralCode($conn) {
    do {
        $referral_code = strtoupper(bin2hex(random_bytes(4)));
        $stmt = $conn->prepare("SELECT COUNT(*) FROM s_users WHERE referral_code = ?");
        $stmt->bind_param("s", $referral_code);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
    } while ($count > 0); // Ensure code is unique

    return $referral_code;
}

// Fetch user details from the 's_users' table
if ($user_id) {
  $stmt = $conn->prepare("SELECT username, email, phone FROM s_users WHERE user_id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->bind_result($username, $email, $phone);
  $stmt->fetch();
  $stmt->close();
}

$email = base64_decode($email);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST['payment'] ?? null;

    if (empty($payment_method)) {
        $error = "Please select a payment method to continue!";
    } else {
        // Redirect based on selected payment method
        if ($payment_method == 'mobileORcard') {
            header("Location: SubmitOrderRequest.php");
        } elseif ($payment_method == 'instamojo') {
            header("Location: cardPaymentGateway.php");
        }
        exit(); // Ensure the script stops after redirect
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles/general.css">
  <link rel="stylesheet" href="styles/activationAndPayment.css">
  <title>BeMula ~ Account activation</title>
</head>
<body class="activationBody">
  <div class="loader"></div>
  <div class="activationMain">
    <!-- Header Section -->
    <header>
      <div class="activationHead">
        <h1>BeMULA AFFILIATE<br><span>Welcome to beMula!</span></h1>
        <img src="images/betradeslogo.jpg" alt="Betrades Logo">
      </div>
      <h3>Activate your account</h3>
    </header>

    <!-- Main Content -->
    <main>
      <section class="activation-details">
      <p class="paymentSuccessful">Congratulations! Your bemula account is successfully crafted. Welcome aboard! Get ready to unlock exciting opportunities and start earning.</p>
        <p>Username: <strong><?php echo htmlspecialchars($username); ?></strong></p>
        <p>Email: <strong><?php echo substr(htmlspecialchars($email), 0, 2) . '***@' . explode('@', htmlspecialchars($email))[1]; ?></strong></p>
        <p>Phone: <strong><?php echo htmlspecialchars($phone); ?></strong></p>
        <p class="activationInfoP">Please complete your account activation by selecting a payment method below:</p>
      </section>

      <!-- Payment Section -->
      <section class="payment-methods">
        <h4>Select Payment Method</h4>
        <!-- Display error message if no payment method is selected -->
        <?php if (!empty($error)) { ?>
            <p class="errorMessage"><?php echo $error; ?></p>
        <?php } ?>
        <form method="POST">
          <!-- Payment Options (e.g., M-Pesa, Card) -->
          <div class="activationPaymentSelect">
            <input type="radio" name="payment" id="mobileORcard" value="mobileORcard">
            <label class="custom-radio" for="mobileORcard">Mobile or Card Payment</label>
          </div>
          <div class="activationPaymentSelect">
            <input type="radio" name="payment" id="instamojo" value="instamojo">
            <label class="custom-radio" for="instamojo">Instamojo</label>
          </div>

          <!-- Activate Button -->
          <button type="submit">Continue</button>
        </form>
      </section>
    </main>
    <div class="mpesaLower">
      <div class="or-divider">OR</div>
      <a href="manualPayment.php">Use Manual activation</a>
      <a href="dashboardAffiliateprograme.php" class="dashboard">GO TO DASHBOARD</a>
    </div>
    <!-- Footer Section -->
    <footer class="activationFooter">
      <a href="privacy-policy.html">Terms & Privacy Policy</a> | 
      <a href="contact-us.php">Contact Support</a>
    </footer>

    <script src="scripts/styles.js"></script>
  </div>
</body>
</html>