<?php 
include 'connection.php';

session_start();

$error = "";
$username = "";
$user_id = $_SESSION['affiliate_user_id'] ?? null; // Assuming user ID is stored in the session


// Fetch user details from the 's_users' table
if ($user_id) {
  $stmt = $conn->prepare("SELECT username, email, phone FROM s_users WHERE user_id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->bind_result($username, $email, $phone);
  $stmt->fetch();
  $stmt->close();
}

$phone = base64_decode($phone);
$email = maskEmail(base64_decode($email));

// Function to mask email addresses
function maskEmail($email) {
  $atPos = strpos($email, '@');
  if ($atPos !== false) {
      $usernamePart = substr($email, 0, 2);
      $maskedUsername = $usernamePart . str_repeat('*', $atPos - 2);
      return $maskedUsername . substr($email, $atPos);
  }
  return $email;
}

$encodedMessage = urlencode("*Hello BETRADES MANAGEMENT:*\nKindly help me activate my affiliate account. Below are my *user credentials:*\n\n*Username* -> $username\n*Phone* -> $phone\n*Email* -> $email\n\nI have already made payment for activation of my affiliate account. My transaction REFERENCE NUMBER is:");
$whatsappLink = "https://wa.me/254759578630?text=$encodedMessage";
$whatsappLink1 = "https://wa.me/254773029440?text=$encodedMessage";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manual ¬ Payment</title>

  <link rel="stylesheet" href="styles/Dashboard.css">
  <link rel="stylesheet" href="styles/general.css">
</head>

<body class="manual">
  <div class="loader"></div>
  <section class="manual">
    <h1>BeMULA MANUAL ACTIVATION</h1>
    <div class="manualBody">
      <div class="card">
        <div>
          <div>
            <h2>Safaricom</h2>
            <img src="images/safaricom logo.png" alt="Safaricom Logo">
          </div>
          <p>1. Go to M-PESA</p>
          <p>2. Lipa na M-PESA</p>
          <p>3. Pay Bill <span>400200</span></p>
          <p>4. Account no. <span>807250</span></p>
          <p>5. Enter Amount <span>200</span></p>
          <p>6. Confirm Paid to <span>CO-OPERATIVE BANK MONEY TRANSFER</span></p>
        </div>
      </div>
      <div class="card">
        <div>
          <div>
            <h2 class="airtel">Airtel</h2>
            <img src="images/airtel logo.png" alt="Airtel Logo">
          </div>
          <p>1. Go to Sim ToolKit or dial *334#</p>
          <p>2. Select 1; M-PESA TILL</p>
          <p>3. Pay Bill <span>400200</span></p>
          <p>4. Account no. <span>807250</span></p>
          <p>5. Confirm Paid to <span>CO-OPERATIVE BANK MONEY TRANSFER</span></p>
          <p>6. Enter Amount <span>200</span></p>
          <p>7. Enter AIRTEL MONEY PIN</p>
        </div>
      </div>
    </div>

    <p class="activationRedirection">Have you made payment?<br>Click on <a href="<?php echo $whatsappLink; ?>" target="_blank">ACTIVATE ME</a> and send a screenshot of the payment message to the admin for activation of your account.<br>If delayed response, send your screenshot to <a href="<?php echo $whatsappLink1; ?>" target="_blank">Admin 2.</a>
    </p>
  </section>
  <script src="scripts/styles.js"></script>
</body>
</html>