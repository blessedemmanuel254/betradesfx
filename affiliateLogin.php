<?php
// Include the database connection file
include 'connection.php';

// Initialize variables for error messages and form data
$error = '';
$mailORusername = '';
$password = '';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form inputs
    $mailORusername = htmlspecialchars(trim($_POST['mailORusername']));
    $encoded_email = htmlspecialchars(trim(base64_encode($_POST['mailORusername'])));
    $password = htmlspecialchars(trim($_POST['pass']));

    // Validate inputs
    if (empty($mailORusername) || empty($password)) {
        $error = 'Both fields are required!';
    } else {
        // Prepare SQL statement to find the user by username or email
        $stmt = $conn->prepare("SELECT user_id, username, email, user_password FROM s_users WHERE username = ? OR email = ? OR email = ?");
        if ($stmt) {
            $stmt->bind_param("sss", $mailORusername, $mailORusername, $encoded_email);
            $stmt->execute();
            $stmt->store_result();

            // Check if a user exists with the provided username or email
            if ($stmt->num_rows > 0) {
                $stmt->bind_result($user_id, $username, $email, $password_hash);
                $stmt->fetch();

                // Verify the password
                if (password_verify($password, $password_hash)) {
                    // Password is correct, set session variables or redirect to a dashboard
                    session_start();
                    $_SESSION['affiliate_user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;

                    // Redirect to a success page or dashboard
                    header("Location: dashboardAffiliateprograme.php");
                    exit();
                } else {
                    $error = 'Invalid password!';
                }
            } else {
                $error = 'No account found with that username or email!';
            }

            // Close the statement
            $stmt->close();
        } else {
            $error = 'Failed to prepare the SQL statement.';
        }
    }

    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BeMula login</title>

  <link rel="stylesheet" href="styles/general.css">
  <link rel="stylesheet" href="styles/sing-up.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
  <div class="sing-up-bar">
      <div class="loginWelcome">
          <h2 class="welcomeMessg">Login Be<span>Mula,</span></h2>

          <div class="sign-up">
              <h1>Sign in to your bemula account.</h1>
              <form method="POST" action="">

                    <?php if (!empty($error)): ?>
                      <div class="error-message"><?php echo $error; ?></div>
                    <?php endif; ?>

                  <div class="inp-box">
                    <input type="text" name="mailORusername" value="<?php echo htmlspecialchars($mailORusername); ?>" required="required">
                    <span>Email or username</span>
                  </div>
                  <p class="forgoP"><a href="#">Forgot Password?</a></p>
                  <div class="inp-box">
                      <input id="password" type="password" name="pass" required="required">
                      <span>Password</span>
                      <i id="eye-icon" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility()"></i>
                  </div>
                  <input class="submit-btn" type="submit" value="Sign in">
                  <p>Don't have a bemula affiliate account? <a href="signup.php">Register account.</a></p>
              </form>
          </div>
      </div>
      
      <div class="loginDescription">
        <img src="images/affiliateSignin.jpg" alt="Sign in Image">
        <p>Welcome back to your affiliate account! We're excited to see you again. Your continued support is greatly appreciated, and together, we can make today even better. Let's get started!</p>
    </div>
  </div>

  <script src="scripts/styles.js"></script>
</body>
</html>
