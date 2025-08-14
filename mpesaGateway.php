<?php 
include 'connection.php';

session_start();

// Initialize error message and user status
$error = "";
$currency = "KES";
$amount = "200";
$paymentSuccess = false;
$paymentInitiated = false; // Flag to check if payment is initiated
$phone = ""; // Initialize phone number for later use

function activateUser($conn, $user_id) {
    $stmt = $conn->prepare("UPDATE s_users SET activation_status = 1, activation_date = NOW() WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
    $stmt->close();
}

function validatePhoneNumber($phone) {
    // Remove any non-numeric characters
    $phone = preg_replace('/\D/', '', $phone);

    // Check if the phone number starts with +254 or 254 and convert it to local format
    if (preg_match('/^254[0-9]{9}$/', $phone)) {
        $phone = '0' . substr($phone, 3); // Replace 254 with 0
    }

    // Validate phone numbers starting with 07 or 01 or the transformed 0
    if (preg_match('/^(07|01)[0-9]{8}$/', $phone)) {
        return $phone;
    } else {
        return false;
    }
}

// Pesapal API Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay'])) {
    $phone = $_POST['phone']; // User's phone input for payment
    

    // Validate the phone number
    $validPhone = validatePhoneNumber($phone);

    if ($validPhone) {
        // Pesapal API credentials
        $consumerKey = "viO5ul9wn8+HuhF9EaxHBCLzsbg2x7cp";
        $consumerSecret = "ImK33wEmMDS7RXP7cy1m0w0fwBI=";
        $callbackUrl = "https://betradesfx.co.ke/pesapal_callback"; // Update with your callback URL
        $pesapalApiUrl = "https://pay.pesapal.com/v3/api/Transactions/SubmitOrderRequest";

        // Generate Pesapal OAuth signature
        $params = array(
            'Amount' => $amount,
            'Currency' => 'KES',
            'Description' => 'BeMULA Account Activation',
            'PhoneNumber' => $validPhone,
            'Email' => 'user@example.com', // Replace with actual email if available
            'CallbackUrl' => $callbackUrl,
            'Reference' => uniqid(), // Generate a unique payment reference
        );

        $data = json_encode($params);
        $ch = curl_init($pesapalApiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . base64_encode($consumerKey . ':' . $consumerSecret)
        ));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200) {
            $responseData = json_decode($response, true);
            if (isset($responseData['OrderTrackingId'])) {
                $paymentReference = $responseData['OrderTrackingId'];
                $paymentInitiated = true;

                // Insert the transaction details into the bemulaactivationtransactions table
                $stmt = $conn->prepare("INSERT INTO bemulaactivationtransactions (user_id, payment_reference, payment_method, amount, payment_date) VALUES (?, ?, 'pesapal', ?, NOW())");
                $stmt->bind_param("isd", $user_id, $paymentReference, $amount);

                if ($stmt->execute()) {
                    $stmt->close();
                } else {
                    $error = "Error saving payment details. Please contact support.";
                }
            } else {
                $error = "Error initiating payment.";
            }
        } else {
            $error = "Error communicating with Pesapal. Please try again later.";
        }
    } else {
        $error = "Please enter a valid number!";
    }
}

// If payment was successful and user clicks to activate account
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['activate'])) {
    $activationSuccess = activateUser($conn, $user_id);
    if ($activationSuccess) {
        echo "Account activated successfully!";
    } else {
        echo "Error activating account.";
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
    <link rel="stylesheet" href="styles/sing-up.css">
    <title>Bemula ~ Account Activation</title>
</head>
<body class="activationBody mpesa">
    <div class="loader"></div>
    <div class="activationMain mpesa">
        <header>
            <div class="activationHead">
              <h1 class="mpesa">MPESA PAYMENT</h1>
              <img class="mpesa" src="images/Mpesa-Logo.png" alt="Betrades Logo">
            </div>
            <h3>Bemula Account activation</h3>
        </header>
        
        <main>
            <section>

                <?php if ($paymentSuccess): ?>
                    <p class="paymentSuccessful">Payment successful! Your payment has been successfully processed. Click on <span>Activate account</span> to access your Bemula dashboard.</p>

                <?php elseif ($paymentInitiated): ?>
                    <p class="processingPayment">Processing your payment... This may take a few moments. Please do not refresh or leave this page!</p>

                <?php else: ?>
                    <p class="activationWlcmMessage">Please enter your M-Pesa number below to complete the transaction process. Ensure the number is correct to avoid transaction delays.</p>
                    <form method="POST">
                        <?php if (!empty($error)): ?>
                            <div class="error-message mpesa">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        <div class="inp-box mpesa">
                            <input autocomplete="off" type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                            <span class="mpesa" for="phone">Phone number</span>
                            <button class="mpesa" type="submit" name="pay">Pay <?php echo $currency;?> <?php echo $amount?></button>
                        </div>
                    </form>
                    <div class="mpesaLower">
                        <div class="or-divider">OR</div>
                        <a href="manualPayment.php">Use Manual activation</a>
                    </div>

                <?php endif; ?>
            </section>
        </main>

        <footer class="activationFooter">
            <a class="mpesa" href="privacy-policy.html">Terms & Privacy Policy</a> | 
            <a href="contact-us.php">Contact Support</a>
          </footer>
    </div>
    <script src="scripts/styles.js"></script>
</body>
</html>