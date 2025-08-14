<?php
include 'connection.php';

$error = "";
$username = "";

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
  
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $phone = trim($_POST['number']);
    $email = trim($_POST['mail']);
    $password = trim($_POST['pass']);
    $confirm_pass = trim($_POST['confirm_pass']);
    $referrer_code = trim($_POST['referral_code']);

    // If referral code is not provided in the form, check the URL
    if (empty($referrer_code) && isset($_GET['referral_code'])) {
        $referrer_code = trim($_GET['referral_code']);
    }

    // Validate input
    if (empty($username) || empty($phone) || empty($email) || empty($password) || empty($confirm_pass)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_pass) {
        $error = "Passwords do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM s_users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Email or username already exists.";
        } else {
            // Check if phone number already exists (both local and international formats)
            $stmt = $conn->prepare("SELECT user_id FROM s_users WHERE phone = ? OR phone = ?");
            $local_phone = preg_replace('/^\+254/', '0', $phone); // Convert to local format
            $international_phone = preg_replace('/^0/', '+254', $phone); // Convert to international format
            $stmt->bind_param("ss", $phone, $local_phone);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "Phone number already exists!";
            } else if (!preg_match('/^(\+?[1-9]\d{1,14}|0\d{9,12})$/', $phone)) {
                $error = "Please enter a valid phone number!";
            } else {
                // Validate referral code
                $referrer_id = NULL;
                if (!empty($referrer_code)) {
                  $stmt = $conn->prepare("SELECT user_id FROM s_users WHERE referral_code = ?");
                  $stmt->bind_param("s", $referrer_code);
                  $stmt->execute();
                  $stmt->bind_result($referrer_id);
                  $stmt->fetch();
                  $stmt->close();

                  if (empty($referrer_id)) {
                    $error = "Invalid referral code.";
                  }
                }

                if (empty($error)) {
                    $new_referral_code = generateReferralCode($conn);
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO s_users (username, phone, email, user_password, referral_code, referrer_id) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssssi", $username, $phone, $email, $hashed_password, $new_referral_code, $referrer_id);

                    if ($stmt->execute()) {
                        $new_user_id = $stmt->insert_id;

                        // Insert referral data if a referrer exists
                        if ($referrer_id) {
                            $stmt = $conn->prepare("INSERT INTO referrals (referrer_id, referred_id, level, earnings) VALUES (?, ?, 1, 2.00)");
                            $stmt->bind_param("ii", $referrer_id, $new_user_id);
                            $stmt->execute();

                            // Level 2 and 3 earnings
                            $stmt = $conn->prepare("SELECT referrer_id FROM referrals WHERE referred_id = ? AND level = 1");
                            $stmt->bind_param("i", $referrer_id);
                            $stmt->execute();
                            $stmt->bind_result($level_2_referrer_id);
                            $stmt->fetch();
                            $stmt->close(); 

                            if ($level_2_referrer_id) {
                                // Insert for Level 2
                                $stmt = $conn->prepare("INSERT INTO referrals (referrer_id, referred_id, level, earnings) VALUES (?, ?, 2, 1.00)");
                                $stmt->bind_param("ii", $level_2_referrer_id, $new_user_id);
                                $stmt->execute();
                                
                                // Fetch Level 3 referrer
                                $stmt = $conn->prepare("SELECT referrer_id FROM referrals WHERE referred_id = ? AND level = 1");
                                $stmt->bind_param("i", $level_2_referrer_id);
                                $stmt->execute();
                                $stmt->bind_result($level_3_referrer_id);
                                $stmt->fetch();
                                $stmt->close(); 
                            
                                if ($level_3_referrer_id) {
                                    // Insert for Level 3
                                    $stmt = $conn->prepare("INSERT INTO referrals (referrer_id, referred_id, level, earnings) VALUES (?, ?, 3, 0.50)");
                                    $stmt->bind_param("ii", $level_3_referrer_id, $new_user_id);
                                    $stmt->execute();
                                    $stmt->close(); 
                                }
                            }
                        }

                        header("Location: adminAffiliateUsers.php");
                        exit();
                    } else {
                        $error = "Error: " . $stmt->error;
                    }

                    $stmt->close();
                }
            }
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>New user~be.trades</title>
    <link rel="website icon" type="png" 
    href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/sing-up.css">
    <link rel="stylesheet" href="styles/footer.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  </head>
  <body class="newUserPage">
    <div class="loader"></div>
    <form class="newUserMainForm" autocomplete="off" method="POST">
      <h1>Add new affiliate user</h1>
      <p>Affiliate user details</p>
      <div class="sign-up admin">
        <?php if (!empty($error)): ?>
          <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <div class="mainUserBox">
          <div class="inp-box admin">
              <input type="text" name="username" required="required" value="<?php echo htmlspecialchars($username ?? ''); ?>">
              <span>Username</span>
          </div>
          <div class="inp-box admin">
            <input type="text" name="number" required="required" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
            <span>Phone</span>
          </div>
        </div>
        <div class="mainUserBox">
          <div class="inp-box admin">
              <input type="email" name="mail" required="required" value="<?php echo htmlspecialchars($email ?? ''); ?>">
              <span>Email</span>
          </div>
          <div class="inp-box admin">
            <input type="text" name="referral_code" value="<?php echo htmlspecialchars($referrer_code ?? ''); ?>">
            <span>Referral code (optional)</span>
          </div>
        </div>
      </div>
      <p>Affiliate user Password</p>
      <div class="sign-up admin">
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input id="password" type="password" name="pass" required="required">
              <span>Password</span>
              <i id="eye-icon" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility()"></i>
            </div>
            <div class="inp-box admin">
              <input id="password2" type="password" name="confirm_pass" required="required">
              <span>Confirm Password</span>
              <i id="eye-icon2" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility2()"></i>
            </div>
          </div>
      </div>
      <div class="newUserBottom">
        <a href="adminAffiliateUsers.php">Go back</a>
        <input class="submit-btn" type="submit" value="Add&nbsp;User">
      </div>
    </form>
    <!--footer section-->
    <footer class="admin">
      <p>Copyright &copy; 2024 <span>Be.Trades </span>&#8226; All rights reserved. Site built by <a href="https://www.instagram.com/blessedemmanuel254">Emmanuel's Developers</a>.</p>
    </footer>
    <script src="scripts/styles.js"></script>
  </body>
</html>