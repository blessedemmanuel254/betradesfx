<?php
include 'connection.php';

session_start();

// Initialize error message and user status
$error = "";
$paymentSuccess = false;
$user_id = $_SESSION['user_id'] ?? null; // Assuming user ID is stored in the session

// Function to update activation status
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
+++
// M-Pesa API Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay'])) {
    $phone = $_POST['phone']; // User's phone input for payment
    $amount = 4; // The $4 activation fee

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
            "PartyA" => $phone,
            "PartyB" => "174379", // Replace with your BusinessShortCode
            "PhoneNumber" => $phone,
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
            $paymentSuccess = true;
        } else {
            $error = "Error in payment: " . $stk_json_response['errorMessage'];
        }
    } else {
        $error = "Error getting access token.";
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
    <title>beMula~Account Activation</title>
</head>
<body class="activationBody mpesa">
    <div class="activationMain mpesa">
        <header>
            <div class="activationHead">
              <h1 class="mpesa">CARD PAYMENT</h1>
            </div>
            <h3 class="card">BeMula ccount activation</h3>
            <a href="https://www.shift4shop.com/credit-card-logos.html" ><img alt="Credit Card Logos" title="Credit Card Logos" src="https://www.shift4shop.com/images/credit-card-logos/cc-lg-4.png" width="250" height="auto"/></a>
        </header>
        
        <main>
            <section>
                <?php if ($paymentSuccess): ?>
                    <p class="paymentSuccessful"><span>Payment was successful!</span> To access your BeMula dashboard, Click on </p><form method="POST"></form>
                        <button class="userActivationButton" type="submit" name="activate">Activate Account</button>
                    </form>
                <?php else: ?>
                    <form method="POST">
                        <div class="inp-box mpesa">
                            <input autocomplete="off" type="text" name="phone" id="phone" required>
                            <span class="mpesa" for="phone">Please enter your phone number</span>
                            <button class="mpesa" type="submit" name="pay">Pay $4</button>
                        </div>
                    </form>

                    <?php if (!empty($error)): ?>
                        <p class="errorMessage"><?php echo $error; ?></p>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>

        <footer class="activationFooter">
            <a href="privacy-policy.html">Terms & Privacy Policy</a> | 
            <a href="contact-us.php">Contact Support</a>
          </footer>
    </div>
</body>
</html>