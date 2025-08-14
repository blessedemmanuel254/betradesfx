<?php
include 'connection.php';
$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $admin_firstName = trim($_POST['adminFname']);
    $admin_lastName = trim($_POST['adminLname']);
    $username = trim($_POST['username']);
    $admin_phone = trim($_POST['adminPhone']);
    $email = trim($_POST['mail']);
    $firstPassword = trim($_POST['pass']);
    $finalPassword = trim($_POST['confirm_pass']);

    // Validate Username: 5-15 alphanumeric characters
    if (!preg_match('/^[a-zA-Z0-9]{5,15}$/', $username)) {
        $error = "Username must be 5-15 alphanumeric characters!";
    }

    // Validate Phone Number: International format or local format with leading 0
    elseif (!preg_match('/^(\+?[1-9]\d{1,14}|0\d{9,12})$/', $admin_phone)) {
        $error = "Please enter a valid phone number!";
    }

    // Validate Email: International standard email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    }

    // Check if passwords match
    elseif ($firstPassword !== $finalPassword) {
        $error = "Passwords do not match!";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM admin_details WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username or Email already exists!";
        } else {
            // Check if phone number already exists (both local and international formats)
            $stmt = $conn->prepare("SELECT id FROM admin_details WHERE admin_phone = ? OR admin_phone = ?");
            $local_phone = preg_replace('/^\+254/', '0', $admin_phone); // Convert to local format
            $international_phone = preg_replace('/^0/', '+254', $admin_phone); // Convert to international format
            $stmt->bind_param("ss", $admin_phone, $local_phone);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "Phone number already exists!";
            } else {
                // Hash the password
                $firstPassword = password_hash($firstPassword, PASSWORD_BCRYPT);

                // Prepare and bind
                $stmt = $conn->prepare("INSERT INTO admin_details (admin_firstName, admin_lastName, username, admin_phone, email, finalPassword) VALUES ( ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $admin_firstName, $admin_lastName, $username, $admin_phone, $email, $firstPassword);

                if ($stmt->execute()) {
                    header("Location: adminLogin.php");
                    exit();
                } else {
                    $error = "Error: " . $stmt->error;
                }
            }
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin signup~be.trades</title>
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
        <div class="signupWelcome">
            <h2 class="welcomeMessg">Betrades <span>Admin</span> Sign Up,</h2>

            <div class="sign-up">
                <h1>Sign&nbsp;Up</h1>
                <h4>It's free and it'll take merely a minute.</h4>
                <form autocomplete="off" method="POST">
                    <?php if (!empty($error)): ?>
                        <div class="error-message">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <div class="inp-box">
                        <input autocomplete="off" type="text" name="adminFname" value="<?php echo htmlspecialchars($admin_firstName ?? ''); ?>" required>
                        <span>First Name</span>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" type="text" name="adminLname" value="<?php echo htmlspecialchars($admin_lastName ?? ''); ?>" required>
                        <span>Last Name</span>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
                        <span>Username</span>
                    </div>
                    <div class="inp-box">
                      <input type="text" name="adminPhone" required="required" value="<?php echo htmlspecialchars($admin_phone ?? ''); ?>">
                      <span>Phone</span>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" type="email" name="mail" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                        <span>Email</span>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" id="password" type="password" name="pass" required>
                        <span>Password</span>
                        <i id="eye-icon" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility()"></i>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" id="password2" type="password" name="confirm_pass" required>
                        <span>Confirm Password</span>
                        <i id="eye-icon2" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility2()"></i>
                    </div>
                    <input class="submit-btn" type="submit" value="Sign&nbsp;Up">
                    <p>Already have an account? <a href="adminLogin.php">Login here</a></p>
                </form>
            </div>
        </div>
        <div class="signupDescription">
            <img src="images/adminSignUpimg.jpg" alt="sign up description">
            <p>We're thrilled to have you as part of our team. As an administrator, you'll play a vital role in managing and improving our platform. Please take a moment to complete your registration, ensuring all details are accurate for a seamless experience. Your contributions are key to our success, and we're excited to embark on this journey together.</p>
        </div>
    </div>
    <script src="scripts/styles.js"></script>
</body>
</html>

<!--CREATE TABLE admin_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_firstName VARCHAR(255) NOT NULL,
    admin_lastName VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    admin_phone VARCHAR(20),
    email VARCHAR(255) NOT NULL UNIQUE,
    finalPassword VARCHAR(255) NOT NULL,
    registrationdate DATETIME DEFAULT CURRENT_TIMESTAMP
);-->