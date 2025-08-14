<?php
include 'RegisterIPN.php';
include 'connection.php';
session_start();
$affiliate_user_id = $_SESSION['affiliate_user_id'] ?? null;

// Fetch user details from the 's_users' table
if ($affiliate_user_id) {
  $stmt = $conn->prepare("SELECT first_name, second_name, username, email, phone FROM s_users WHERE user_id = ?");
  $stmt->bind_param("i", $affiliate_user_id);
  $stmt->execute();
  $stmt->bind_result($first_name, $last_name, $username, $email, $phone);
  $stmt->fetch();
  $stmt->close();
}

$email = base64_decode($email);

include 'COUNTRY-SPECIFIC.php';
$amount = $requiredCapital;

$merchantreference = rand(1, 1000000000000000000);
$callbackurl = "https://betradesfx.co.ke/response-page.php";
$branch = "BETRADES MANAGEMENT";
$middle_name = "Odari";
$email_address = "betrades23@gmail.com";
if(APP_ENVIROMENT == 'sandbox'){
  $submitOrderUrl = "https://cybqa.pesapal.com/pesapalv3/api/Transactions/SubmitOrderRequest";
}elseif(APP_ENVIROMENT == 'live'){
  $submitOrderUrl = "https://pay.pesapal.com/v3/api/Transactions/SubmitOrderRequest";
}else{
  echo "Invalid APP_ENVIROMENT";
  exit;
}
                                                                 
$headers = array(
    "Accept: application/json",
    "Content-Type: application/json",
    "Authorization: Bearer $token"
);

// Request payload
$data = array(
  "id" => "$merchantreference",
  "currency" => "$currency",
  "amount" => $amount,
  "description" => "Account activation",
  "callback_url" => "$callbackurl",
  "notification_id" => "$ipn_id",
  "branch" => "$branch",
  "billing_address" => array(
      "email_address" => "$email",
      "phone_number" => "$phone",
      "country_code" => "KE",
      "first_name" => "$first_name",
      "middle_name" => "$middle_name",
      "last_name" => "$last_name",
      "line_1" => "BETRADES MANAGEMENT",
      "line_2" => "",
      "city" => "",
      "state" => "",
      "postal_code" => "",
      "zip_code" => ""
  )
);

$ch = curl_init($submitOrderUrl);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$responseCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response);
$redirect_url = $data->redirect_url;
echo "<script>window.location.href='$redirect_url'</script>";