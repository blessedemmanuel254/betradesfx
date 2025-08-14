<?php
    $servername = "localhost";
    $username = "scoayybi_blessedemmanuel254";
    $password = "1745Sjm*1745";
    $dbname = "scoayybi_betradesfxserver";
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>

In my affiliate programe with Ksh. 200 as the activation fee, there are 3 levels of earning;
Level 1 = Ksh. 100
Level 2 = Ksh. 40
Level 3 = Ksh. 20

For someone to earn, person A, they must activate their account with Ksh. 200. When person A invites person B, the referrer will earn Ksh. 100 of the referred capital(Ksh. 200 activation fee); this is level 1. When person B invites person C, the referrer in this case, person B, will earn Ksh. 100 of the referred capital and person A who is the grand upline will earn Ksh. 40 for referring person C indirectly: this is level 2. If person C invites person D, person A will earn Ksh. 20, person B will earn Ksh. 40 and the referrer will earn Ksh. 100: this is level 3 of person A and this is as far as person A can earn and the circle continues. The remaining amount from users' capital (Ksh. 40) is company's profit.

<?php 
include 'connection.php';

$currency

session_start();

// Initialize error message and user status
$error = "";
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


// M-Pesa API Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay'])) {
    $phone = $_POST['phone']; // User's phone input for payment
    $amount = 4; // The $4 activation fee

    // Validate the phone number
    $validPhone = validatePhoneNumber($phone);

    if ($validPhone) {
        // Get access token
        $token_url = "https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";
        $credentials = base64_encode('your_live_consumer_key:your_live_consumer_secret'); // Use live credentials
        $curl = curl_init($token_url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Authorization: Basic $credentials"));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($curl);
        $json_response = json_decode($response);
        curl_close($curl);

        if (isset($json_response->access_token)) {
            $access_token = $json_response->access_token;

            // Initiate M-Pesa payment
            $stk_url = "https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest";
            $callback_url = "https://yourlivewebsite.com/callback_url"; // Define your live callback URL
            $data = array(
                "BusinessShortCode" => "174379", // Replace with your live shortcode
                "Password" => base64_encode("174379" . "your_live_lipa_na_mpesa_online_passkey" . date("YmdHis")),
                "Timestamp" => date("YmdHis"),
                "TransactionType" => "CustomerPayBillOnline",
                "Amount" => $amount,
                "PartyA" => $validPhone,
                "PartyB" => "174379", // Replace with your BusinessShortCode
                "PhoneNumber" => $validPhone,
                "CallBackURL" => $callback_url,
                "AccountReference" => "beMULA Activation",
                "TransactionDesc" => "Activate account"
            );

            $stk_curl = curl_init($stk_url);
            curl_setopt($stk_curl, CURLOPT_HTTPHEADER, array("Authorization: Bearer $access_token", "Content-Type: application/json"));
            curl_setopt($stk_curl, CURLOPT_POST, true);
            curl_setopt($stk_curl, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($stk_curl, CURLOPT_RETURNTRANSFER, true);
            $stk_response = curl_exec($stk_curl);
            $stk_json_response = json_decode($stk_response, true);
            curl_close($stk_curl);

            // Check payment response
            if (isset($stk_json_response['ResponseCode']) && $stk_json_response['ResponseCode'] == "0") {
                // Payment initiated successfully, awaiting callback to confirm payment
                $payment_reference = $stk_json_response['CheckoutRequestID']; // Assuming this is the payment reference
                $paymentInitiated = true;

                // Insert the transaction details into the bemulaactivationtransactions table
                $stmt = $conn->prepare("INSERT INTO bemulaactivationtransactions (user_id, payment_reference, payment_method, amount, payment_date) VALUES (?, ?, 'mpesa', ?, NOW())");
                $stmt->bind_param("isd", $user_id, $payment_reference, $amount);

                if ($stmt->execute()) {
                    $stmt->close();
                } else {
                    $error = "Error saving payment details. Please contact support.";
                }
            } else {
                $error = "Error in payment: " . $stk_json_response['errorMessage'];
            }
        } else {
            $error = "Error getting access token.";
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
                    <p class="paymentSuccessful"><span>Payment was successful!</span> Thank you! Your payment has been successfully processed. To access your BeMula dashboard, click on the button below.</p>
                    <form method="POST">
                        <button class="userActivationButton" type="submit" name="activate">Activate Account</button>
                    </form>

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
                            <button class="mpesa" type="submit" name="pay">Pay <?php echo $currency;?> <?php echo $currency?></button>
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