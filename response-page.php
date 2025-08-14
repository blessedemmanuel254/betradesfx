<?php
//https://12eb-41-81-142-80.ngrok-free.app/pesapal/callback.php
//?OrderTrackingId=1c298d87-ef37-4e7c-ab33-de3dfccce94d
//&OrderMerchantReference=92582762768768274
include 'acesstoken.php';
include 'connection.php';
session_start();
$userId = $_SESSION['affiliate_user_id'] ?? null;

$OrderTrackingId = $_GET['OrderTrackingId'];
$OrderMerchantReference = $_GET['OrderMerchantReference'];
if(APP_ENVIROMENT == 'sandbox'){
  $getTransactionStatusUrl = "https://cybqa.pesapal.com/pesapalv3/api/Transactions/GetTransactionStatus?orderTrackingId=$OrderTrackingId";
}elseif(APP_ENVIROMENT == 'live'){
  $getTransactionStatusUrl = "https://pay.pesapal.com/v3/api/Transactions/GetTransactionStatus?orderTrackingId=$OrderTrackingId";
}else{
  echo "Invalid APP_ENVIROMENT";
  exit;
}

$headers = array(
  "Accept: application/json",
  "Content-Type: application/json",
  "Authorization: Bearer $token"
);

$ch = curl_init($getTransactionStatusUrl);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$responseCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response);
$paymentStatus = $data->payment_status_description;


if ($userId) {
  if ($paymentStatus === "Completed") {

    // 1. Fetch the user's current activation status and referrer ID
    $stmt = $conn->prepare("SELECT activation_status, referrer_id FROM s_users WHERE user_id = ?");
    if (!$stmt) {
      session_start();
      $_SESSION['affiliate_user_id'] = $userId;
      $_SESSION['username'] = $username;
      header("Location: bemulaActivationPage.php");
      exit();
    }                                                                       
    $stmt->bind_param("i", $userId);
    $stmt->execute();                                                                                                                         
    $stmt->store_result();                                                        

    if ($stmt->num_rows === 0) {
        header("Location: signup.php");
        $stmt->close();
        exit;
    }

    $stmt->bind_result($activation_status, $referrerId);
    $stmt->fetch();
    $stmt->close();

    $newStatus = 1;
    // Update the user's activation status
    $updateStmt = $conn->prepare("UPDATE s_users SET activation_status = ? WHERE user_id = ?");
    if (!$updateStmt) {
      session_start();
      $_SESSION['affiliate_user_id'] = $userId;
      $_SESSION['username'] = $username;
      header("Location: bemulaActivationPage.php");
      exit();
    }
    $updateStmt->bind_param("ii", $newStatus, $userId);

    if ($updateStmt->execute()) {
        $updateStmt->close();

        // 3. Update referral counts for each level
        $currentReferrer = $referrerId;
        $level = 1;

        while ($currentReferrer && $level <= 3) {
            // Fetch the current referral count for this referrer
            $stmt = $conn->prepare("SELECT referral_count FROM s_users WHERE user_id = ?");
            if (!$stmt) {
              session_start();
              $_SESSION['affiliate_user_id'] = $userId;
              header("Location: bemulaActivationPage.php");
              exit();
            }
            $stmt->bind_param("i", $currentReferrer);
            $stmt->execute();
            $stmt->bind_result($referralCountJson);
            $stmt->fetch();
            $stmt->close();

            $referralCounts = json_decode($referralCountJson, true) ?: ['level_1' => 0, 'level_2' => 0, 'level_3' => 0];
            $key = "level_$level";

            if ($newStatus === 1) {
                // Activation: Increment the referral count
                $referralCounts[$key] = isset($referralCounts[$key]) ? $referralCounts[$key] + 1 : 1;
            } else {
                // Deactivation: Decrement the referral count, ensuring it doesn't go below 0
                if (isset($referralCounts[$key]) && $referralCounts[$key] > 0) {
                    $referralCounts[$key]--;
                }
            }

            // Update the referral count in the database
            $updatedReferralCountJson = json_encode($referralCounts);
            $updateStmt = $conn->prepare("UPDATE s_users SET referral_count = ? WHERE user_id = ?");
            if (!$updateStmt) {
              session_start();
              $_SESSION['affiliate_user_id'] = $userId;
              header("Location: bemulaActivationPage.php");
              exit();
            }
            $updateStmt->bind_param("si", $updatedReferralCountJson, $currentReferrer);
            $updateStmt->execute();
            $updateStmt->close();

            // Move to the next referrer
            $stmt = $conn->prepare("SELECT referrer_id FROM s_users WHERE user_id = ?");
            if (!$stmt) {
              session_start();
              $_SESSION['affiliate_user_id'] = $userId;
              header("Location: bemulaActivationPage.php");
              exit();
            }
            $stmt->bind_param("i", $currentReferrer);
            $stmt->execute();
            $stmt->bind_result($nextReferrer);
            $stmt->fetch();
            $stmt->close();

            $currentReferrer = $nextReferrer;
            $level++;
        }
    }

    header("Location: dashboardAffiliateprograme.php");
  } elseif ($paymentStatus === "Failed") {
    session_start();
    $_SESSION['affiliate_user_id'] = $userId;
    header("Location: bemulaActivationPage.php");
    exit();
  }
}



