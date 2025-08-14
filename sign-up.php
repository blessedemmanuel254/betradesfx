<?php
include 'connection.php';
//VPFOIL7KYOZ5OW5OGFLLU3BRBRQTIAQ4 ngrok auth-key
$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = $_POST['fname'];
    $lastName = $_POST['lname'];
    $username = $_POST['username'];
    $countrySelect = $_POST['country'];
    $email = $_POST['mail'];
    $firstPassword = $_POST['pass'];
    $finalPassword = $_POST['confirm_pass'];
    
    // Validate email: Use PHP's filter_var for validation 
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } 
    // Check if passwords match
    elseif ($firstPassword !== $finalPassword) {
        $error = "Passwords do not match!";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Username or Email already exists!";
        } else {
            // Hash the password
            $firstPassword = password_hash($firstPassword, PASSWORD_BCRYPT);

            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO users (firstName, lastName, username, countrySelect, email, finalPassword) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $firstName, $lastName, $username, $countrySelect, $email, $firstPassword);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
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
    <title>Sign up~be.trades</title>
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
            <h2 class="welcomeMessg">Betrades <span>User</span> Sign Up,</h2>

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
                        <input autocomplete="off" type="text" name="fname" value="<?php echo htmlspecialchars($firstName ?? ''); ?>" required>
                        <span>First Name</span>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" type="text" name="lname" value="<?php echo htmlspecialchars($lastName ?? ''); ?>" required>
                        <span>Last Name</span>
                    </div>
                    <div class="inp-box">
                        <input autocomplete="off" type="text" name="username"  value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
                        <span>Username</span>
                    </div>
                    <div class="inp-box">
                    <select id="countrySelect" name="country" required>
                    <option value="">--Select your country--</option>
                    <option>Afghanistan</option>
                    <option>Albania</option>
                    <option>Algeria</option>
                    <option>Andorra</option>
                    <option>Angola</option>
                    <option>Antigua & Barbuda</option>
                    <option>Argentina</option>
                    <option>Armenia</option>
                    <option>Australia</option>
                    <option>Austria</option>
                    <option>Azerbaijan</option>
                    <option>Bahamas</option>
                    <option>Bahrain</option>
                    <option>Bangladesh</option>
                    <option>Barbados</option>
                    <option>Belarus</option>
                    <option>Belgium</option>
                    <option>Belize</option>
                    <option>Benin</option>
                    <option>Bhutan</option>
                    <option>Bolivia</option>
                    <option>Bosnia & Herzegovina</option>
                    <option>Botswana</option>
                    <option>Brazil</option>
                    <option>Brunei</option>
                    <option>Bulgaria</option>
                    <option>Burkina Faso</option>
                    <option>Burundi</option>
                    <option>Cabo Verde</option>
                    <option>Cambodia</option>
                    <option>Cameroon</option>
                    <option>Canada</option>
                    <option>Central African Republic</option>
                    <option>Chad</option>
                    <option>Chile</option>
                    <option>China</option>
                    <option>Colombia</option>
                    <option>Comoros</option>
                    <option>Congo, DRC</option>
                    <option>Costa Rica</option>
                    <option>Cote d`Ivoire</option>
                    <option>Croatia</option>
                    <option>Cuba</option>
                    <option>Cyprus</option>
                    <option>Czech Republic</option>
                    <option>Denmark</option>
                    <option>Djibouti</option>
                    <option>Dominica</option>
                    <option>Dominican Republic</option>
                    <option>East Timor</option>
                    <option>Ecuador</option>
                    <option>Egypt</option>
                    <option>El Salvador</option>
                    <option>Equatorial Guinea</option>
                    <option>Eritrea</option>
                    <option>Estonia</option>
                    <option>Eswatini</option>
                    <option>Ethiopia</option>
                    <option>Fiji</option>
                    <option>Finland</option>
                    <option>France</option>
                    <option>Gabon</option>
                    <option>Gambia</option>
                    <option>Georgia</option>
                    <option>Germany</option>
                    <option>Ghana</option>
                    <option>Greece</option>
                    <option>Grenada</option>
                    <option>Guatemala</option>
                    <option>Guinea</option>
                    <option>Guinea-Bissau</option>
                    <option>Guyana</option>
                    <option>Haiti</option>
                    <option>Honduras</option>
                    <option>Hungary</option>
                    <option>Iceland</option>
                    <option>India</option>
                    <option>Indonesia</option>
                    <option>Iran</option>
                    <option>Iraq</option>
                    <option>Ireland</option>
                    <option>Israel</option>
                    <option>Italy</option>
                    <option>Jamaica</option>
                    <option>Japan</option>
                    <option>Jordan</option>
                    <option>Kazakhstan</option>
                    <option>Kenya</option>
                    <option>Kiribati</option>
                    <option>Korea, North</option>
                    <option>Korea, South</option>
                    <option>Kosovo</option>
                    <option>Kuwait</option>
                    <option>Kyrgyzstan</option>
                    <option>Laos</option>
                    <option>Latvia</option>
                    <option>Lebanon</option>
                    <option>Lesotho</option>
                    <option>Liberia</option>
                    <option>Libya</option>
                    <option>Liechtenstein</option>
                    <option>Lithuania</option>
                    <option>Luxembourg</option>
                    <option>Madagascar</option>
                    <option>Malawi</option>
                    <option>Malaysia</option>
                    <option>Maldives</option>
                    <option>Mali</option>
                    <option>Malta</option>
                    <option>Marshall Islands</option>
                    <option>Mauritania</option>
                    <option>Mauritius</option>
                    <option>Mexico</option>
                    <option>Micronesia</option>
                    <option>Moldova</option>
                    <option>Monaco</option>
                    <option>Mongolia</option>
                    <option>Montenegro</option>
                    <option>Morocco</option>
                    <option>Mozambique</option>
                    <option>Myanmar (Burma)</option>
                    <option>Namibia</option>
                    <option>Nauru</option>
                    <option>Nepal</option>
                    <option>Netherlands</option>
                    <option>New Zealand</option>
                    <option>Nicaragua</option>
                    <option>Niger</option>
                    <option>Nigeria</option>
                    <option>North Macedonia</option>
                    <option>Norway</option>
                    <option>Oman</option>
                    <option>Pakistan</option>
                    <option>Palau</option>
                    <option>Panama</option>
                    <option>Papua New Guinea</option>
                    <option>Paraguay</option>
                    <option>Peru</option>
                    <option>Philippines</option>
                    <option>Poland</option>
                    <option>Portugal</option>
                    <option>Qatar</option>
                    <option>Romania</option>
                    <option>Russia</option>
                    <option>Rwanda</option>
                    <option>Saint Kitts & N.</option>
                    <option>Saint Lucia</option>
                    <option>Saint Vincent & the G.</option>
                    <option>Samoa</option>
                    <option>San Marino</option>
                    <option>Sao Tome & P.</option>
                    <option>Saudi Arabia</option>
                    <option>Senegal</option>
                    <option>Serbia</option>
                    <option>Seychelles</option>
                    <option>Sierra Leone</option>
                    <option>Singapore</option>
                    <option>Slovakia</option>
                    <option>Slovenia</option>
                    <option>Solomon Islands</option>
                    <option>Somalia</option>
                    <option>South Africa</option>
                    <option>South Sudan</option>
                    <option>Spain</option>
                    <option>Sri Lanka</option>
                    <option>Sudan</option>
                    <option>Suriname</option>
                    <option>Sweden</option>
                    <option>Switzerland</option>
                    <option>Syria</option>
                    <option>Taiwan</option>
                    <option>Tajikistan</option>
                    <option>Tanzania</option>
                    <option>Thailand</option>
                    <option>Togo</option>
                    <option>Tonga</option>
                    <option>Trinidad & Tobago</option>
                    <option>Tunisia</option>
                    <option>Turkey</option>
                    <option>Turkmenistan</option>
                    <option>Tuvalu</option>
                    <option>Uganda</option>
                    <option>Ukraine</option>
                    <option>United Arab Emirates</option>
                    <option>United Kingdom (UK)</option>
                    <option>United States (USA)</option>
                    <option>Uruguay</option>
                    <option>Uzbekistan</option>
                    <option>Vanuatu</option>
                    <option>Vatican City</option>
                    <option>Venezuela</option>
                    <option>Vietnam</option>
                    <option>Yemen</option>
                    <option>Zambia</option>
                    <option>Zimbabwe</option>
                    <!-- Add more options as needed -->
                </select>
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
                    <p>By clicking the Sign Up button you agree to our <a href="#">Terms & Privacy Policy</a></p>
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </form>
            </div>
        </div>
        <div class="signupDescription">
            <img src="images/sign-up.jpg" alt="sign up description">
            <p>Welcome to our trading community! We're delighted to have you join us on this journey. Your presence adds value, and we're excited to learn and grow together.</p>
        </div>
    </div>
    <script src="scripts/styles.js"></script>
</body>
</html>