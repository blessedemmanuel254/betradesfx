
<?php
include 'connection.php';

$error = '';
$mailORusername = '';
$password = '';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form inputs
    $mailORusername = htmlspecialchars(trim($_POST['mailORusername']));
    $password = htmlspecialchars(trim($_POST['pass']));

    // Validate inputs
    if (empty($mailORusername) || empty($password)) {
        $error = 'Both fields are required!';
    } else {
        // Prepare SQL statement to find the user by username or email
        $stmt = $conn->prepare("SELECT id, username, email, finalPassword FROM users WHERE username = ? OR email = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $mailORusername, $mailORusername);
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
                    $_SESSION['main_user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;

                    // Redirect to a success page or dashboard
                    header("Location: Dashboard.php");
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
            $error = 'Failed to prepare the SQL statement!';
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
    <title>Login~be.trades</title>
    <link rel="website icon" type="png" href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/sing-up.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
</head>
<body>
    <div class="loader"></div>
    <!--body section-->
    <main class="main1" id="cartRoot">
        <div class="cartHead">
            <span class="material-icons-outlined" onclick="toggleCarttSidebar()">close</span>
            <h1>My Cart</h1>
        </div>
        <p id="js-emptyCart" class="js-itemsP">Your cart is Empty !</p>
        <div id="cartItem"></div>
        <div class="foot">
            <p>Total :</p>
            <p id="total"><strong>$0</strong></p>
        </div>
        <a href="thankyouConstructionPage.php" class="cartPlaceOrder">Place&nbsp;Order</a>
    </main>

    <div class="sing-up-bar">
        <div class="loginWelcome">
            <h2 class="welcomeMessg">Welcome <span>back,</span></h2>

            <div class="sign-up">
                <h1>Login to betrades account</h1>
                <form method="POST">
                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                    <div class="inp-box">
                        <input type="text" name="mailORusername" value="<?php echo htmlspecialchars($mailORusername); ?>" required="required">
                        <span>Email or username</span>
                    </div>
                    <p class="forgoP"><a href="thankyouConstructionPage.php">Forgot Password?</a></p>
                    <div class="inp-box">
                        <input id="password" type="password" name="pass" required="required">
                        <span>Password</span>
                        <i id="eye-icon" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility()"></i>
                    </div>
                    <input class="submit-btn" type="submit" value="Login">
                    <p>Don't have a betrades main account? <a href="sign-up.php">Sign Up.</a></p>
                </form>
            </div>
        </div>
        <div class="loginDescription">
            <img src="images/login.jpg" alt="Login_Image">
            <p>Welcome back! We're thrilled to see you here again. Your continued support means the world to us. Let's make today even better together!</p>
        </div>
    </div>
    <script src="scripts/styles.js"></script>
</body>
</html>