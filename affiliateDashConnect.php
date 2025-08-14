<?php
include 'dashboardConnect.php';
// Fetch user information
$stmt = $conn->prepare("SELECT username, email, phone, additionals_balance, activation_status, referral_code FROM s_users WHERE user_id = ?");
$stmt->bind_param("i", $affiliate_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $affUsername = $row['username'];
    $phone = $row['phone'];
    $email = $row['email'];
    $additionalEarnings = $row['additionals_balance'];
    $my_referral_code = $row['referral_code'];
    $activation_status = $row['activation_status'];
    $referral_link = "https://bemula.betradesfx.co.ke/signup.php?ref=" . urlencode($row['username']);

    if ($activation_status != 1) {
        session_start();
        $_SESSION['affiliate_user_id'] = $affiliate_user_id;
        header("Location: bemulaActivationPage.php");
        exit();
    }
} else {
    header("Location: affiliateLogin.php");
    exit();
}

include 'COUNTRY-SPECIFIC.php';

// Calculate earnings
$level1Earning = 0.5 * $capital;
$level2Earning = 0.2 * $capital;
$level3Earning = 0.1 * $capital;

$affUsername = ucfirst($affUsername);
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

// SQL query to calculate the total withdrawn
$sql = "SELECT SUM(amount_before_deduction) AS total_withdrawn 
        FROM withdrawal 
        WHERE user_id = ?";

// Prepare statement
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $affiliate_user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_withdrawn = $row['total_withdrawn'] ?? 0.00;

// SQL query to calculate the total pending
$sql = "SELECT SUM(amount_after_deduction) AS total_pending 
        FROM withdrawal 
        WHERE user_id = ? AND status = 'Pending'";

// Prepare statement
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $affiliate_user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_pending = $row['total_pending'] ?? 0.00;

// Level 1 Earnings
$level1Query = $conn->prepare("
    SELECT COUNT(*) as level1_count 
    FROM s_users 
    WHERE referrer_id = ? AND activation_status = 1
");
$level1Query->bind_param("i", $affiliate_user_id);
$level1Query->execute();
$level1Result = $level1Query->get_result();
$level1Row = $level1Result->fetch_assoc();
$level1Count = $level1Row['level1_count'];
$level1Earnings = $level1Count * $level1Earning;

// Level 2 Earnings
$level2Query = $conn->prepare("
    SELECT COUNT(*) as level2_count 
    FROM s_users 
    WHERE referrer_id IN (
        SELECT user_id FROM s_users WHERE referrer_id = ? AND activation_status = 1
    ) AND activation_status = 1
");

$level2Query->bind_param("i", $affiliate_user_id);
$level2Query->execute();
$level2Result = $level2Query->get_result();
$level2Row = $level2Result->fetch_assoc();
$level2Count = $level2Row['level2_count'];
$level2Earnings = $level2Count * $level2Earning;

// Level 3 Earnings
$level3Query = $conn->prepare("
    SELECT COUNT(*) as level3_count 
    FROM s_users 
    WHERE referrer_id IN (
        SELECT user_id FROM s_users WHERE referrer_id IN (
            SELECT user_id FROM s_users WHERE referrer_id = ? AND activation_status = 1
        ) AND activation_status = 1
    ) AND activation_status = 1
");
$level3Query->bind_param("i", $affiliate_user_id);
$level3Query->execute();
$level3Result = $level3Query->get_result();
$level3Row = $level3Result->fetch_assoc();
$level3Count = $level3Row['level3_count'];
$level3Earnings = $level3Count * $level3Earning;

// Calculate the total balance
$totalProfits = $level1Earnings + $level2Earnings + $level3Earnings + $additionalEarnings;

// Fetch user balance
$stmt = $conn->prepare("SELECT referral_count, spin_balance, trivia_balance FROM s_users WHERE user_id = ?");
$stmt->bind_param("i", $affiliate_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found.";
    exit();
}

$row = $result->fetch_assoc();
$currentBalance = $totalProfits - $total_withdrawn;
$minimumwithdrawBalance = number_format($level1Earning * 3);
$spinBalance = $row['spin_balance'];
$triviaBalance = $row['trivia_balance'];
$percentage_profit = ($totalProfits / $capital) * 100;

// Close prepared statements*/
$level1Query->close();
$level2Query->close();
$level3Query->close();
$stmt->close();
?>