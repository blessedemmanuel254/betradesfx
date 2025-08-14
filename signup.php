<?php
include 'connection.php';
session_start(); // Start session to store user_id

$error = "";
$username = "";
$countrySelect = "";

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
    $firstName = strtoupper($_POST['fname']);
    $lastName = strtoupper($_POST['lname']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['number']);
    $email = trim($_POST['mail']);
    $countrySelect = $_POST['country'];
    $password = trim($_POST['pass']);
    $confirm_pass = trim($_POST['confirm_pass']);
    $referrer_code = trim($_POST['referral_code']);
    $referrer_username = isset($_GET['ref']) ? trim($_GET['ref']) : '';
    
    // If no referral_code, use referrer_username from URL
    if (empty($referrer_code) && empty($referrer_id) && !empty($referrer_username)) {
      $stmt = $conn->prepare("SELECT user_id, referral_code FROM s_users WHERE username = ?");
      $stmt->bind_param("s", $referrer_username);
      $stmt->execute();
      $stmt->bind_result($referrer_id, $referrer_code);
      $stmt->fetch();
      $stmt->close();
    }
    
    // Validate input
    if (empty($username) || empty($phone) || empty($email) || empty($password) || empty($confirm_pass)) {
      $error = "All fields are required.";
    } elseif ($password !== $confirm_pass) {
      $error = "Passwords do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = "Please enter a valid email!";
    } elseif (strpos($username, ' ') !== false) {
      $error = 'Username should not have space(s)!';
    } elseif (strlen($username) < 5) {
      $error = 'Username is too short!';
    } elseif (strlen($username) > 20) {
      $error = 'Username is too long!';
    } else {
        $encrypted_email = base64_encode($email);

        // Check if the email or username already exists
        $checkUserQuery = "SELECT * FROM s_users WHERE email = ? OR username = ?";
        $stmt = $conn->prepare($checkUserQuery);
        $stmt->bind_param("ss", $encrypted_email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
          $error = "Username or email already exists.";
        } else {
            // Prepare the statement to check for the encrypted phone number
            $stmt = $conn->prepare("SELECT user_id FROM s_users WHERE phone = ?");
            $stmt->bind_param("s", $phone);
            $stmt->execute();
            $stmt->store_result();


            if (!preg_match('/^(\+{1}\d{1,14}|0\d{9,12})$/', $phone)) {
                $error = "Please enter a valid phone number!";
            } if ($stmt->num_rows > 0) {
                $error = "Phone number already exists!";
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
                        $error = "Invalid referral code!";
                    }
                }

                if (empty($error)) {
                    $new_referral_code = generateReferralCode($conn);
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO s_users (first_name, second_name, username, phone, email, country, user_password, referral_code, referrer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssssssi", $firstName, $lastName, $username, $phone, $encrypted_email, $countrySelect, $hashed_password, $new_referral_code, $referrer_id);

                    if ($stmt->execute()) {
                        $new_user_id = $stmt->insert_id;
                        $_SESSION['affiliate_user_id'] = $new_user_id;
                        header("Location: dashboardAffiliateprograme.php");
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
  <title>Bemula Sign-Up</title>

  <link rel="stylesheet" href="styles/sing-up.css">
  <link rel="stylesheet" href="styles/general.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
  <div class="sing-up-bar">
      <div class="signupWelcome">
          <h2 class="welcomeMessg">Register&nbsp;Be<span>mula</span> account.</h2>

          <div class="sign-up">
              <h1>Bemula&nbsp;registration</h1>
              <h4>Trade forex as well as earn with our affiliate program.</h4>
              <form method="POST" action="">
                  <?php if (!empty($error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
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
                    <input type="text" name="username" required="required" value="<?php echo htmlspecialchars($username ?? ''); ?>">
                    <span>Username</span>
                  </div>
                  <div class="inp-box">
                    <input type="text" name="number" required="required" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                    <span>Phone</span>
                  </div>
                  <div class="inp-box">
                    <input type="email" name="mail" required="required" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    <span>Email</span>
                  </div>
                  <div class="inp-box">
                    <select id="countrySelect" name="country" required>
                    <option value="">--Select your country--</option>
                    <option value="Afghanistan" <?php echo ($countrySelect === 'Afghanistan') ? 'selected' : ''; ?>>Afghanistan</option>
                    <option value="Albania" <?php echo ($countrySelect === 'Albania') ? 'selected' : ''; ?>>Albania</option>
                    <option value="Algeria" <?php echo ($countrySelect === 'Algeria') ? 'selected' : ''; ?>>Algeria</option>
                    <option value="Andorra" <?php echo ($countrySelect === 'Andorra') ? 'selected' : ''; ?>>Andorra</option>
                    <option value="Angola" <?php echo ($countrySelect === 'Angola') ? 'selected' : ''; ?>>Angola</option>
                    <option value="Antigua & Barbuda" <?php echo ($countrySelect === 'Antigua & Barbuda') ? 'selected' : ''; ?>>Antigua & Barbuda</option>
                    <option value="Argentina" <?php echo ($countrySelect === 'Argentina') ? 'selected' : ''; ?>>Argentina</option>
                    <option value="Armenia" <?php echo ($countrySelect === 'Armenia') ? 'selected' : ''; ?>>Armenia</option>
                    <option value="Australia" <?php echo ($countrySelect === 'Australia') ? 'selected' : ''; ?>>Australia</option>
                    <option value="Austria" <?php echo ($countrySelect === 'Austria') ? 'selected' : ''; ?>>Austria</option>
                    <option value="Azerbaijan" <?php echo ($countrySelect === 'Azerbaijan') ? 'selected' : ''; ?>>Azerbaijan</option>
                    <option value="Bahamas" <?php echo ($countrySelect === 'Bahamas') ? 'selected' : ''; ?>>Bahamas</option>
                    <option value="Bahrain" <?php echo ($countrySelect === 'Bahrain') ? 'selected' : ''; ?>>Bahrain</option>
                    <option value="Bangladesh" <?php echo ($countrySelect === 'Bangladesh') ? 'selected' : ''; ?>>Bangladesh</option>
                    <option value="Barbados" <?php echo ($countrySelect === 'Barbados') ? 'selected' : ''; ?>>Barbados</option>
                    <option value="Belarus" <?php echo ($countrySelect === 'Belarus') ? 'selected' : ''; ?>>Belarus</option>
                    <option value="Belgium" <?php echo ($countrySelect === 'Belgium') ? 'selected' : ''; ?>>Belgium</option>
                    <option value="Belize" <?php echo ($countrySelect === 'Belize') ? 'selected' : ''; ?>>Belize</option>
                    <option value="Benin" <?php echo ($countrySelect === 'Benin') ? 'selected' : ''; ?>>Benin</option>
                    <option value="Bhutan" <?php echo ($countrySelect === 'Bhutan') ? 'selected' : ''; ?>>Bhutan</option>
                    <option value="Bolivia" <?php echo ($countrySelect === 'Bolivia') ? 'selected' : ''; ?>>Bolivia</option>
                    <option value="Bosnia & Herzegovina" <?php echo ($countrySelect === 'Bosnia & Herzegovina') ? 'selected' : ''; ?>>Bosnia & Herzegovina</option>
                    <option value="Botswana" <?php echo ($countrySelect === 'Botswana') ? 'selected' : ''; ?>>Botswana</option>
                    <option value="Brazil" <?php echo ($countrySelect === 'Brazil') ? 'selected' : ''; ?>>Brazil</option>
                    <option value="Brunei" <?php echo ($countrySelect === 'Brunei') ? 'selected' : ''; ?>>Brunei</option>
                    <option value="Bulgaria" <?php echo ($countrySelect === 'Bulgaria') ? 'selected' : ''; ?>>Bulgaria</option>
                    <option value="Burkina Faso" <?php echo ($countrySelect === 'Burkina Faso') ? 'selected' : ''; ?>>Burkina Faso</option>
                    <option value="Burundi" <?php echo ($countrySelect === 'Burundi') ? 'selected' : ''; ?>>Burundi</option>
                    <option value="Cabo Verde" <?php echo ($countrySelect === 'Cabo Verde') ? 'selected' : ''; ?>>Cabo Verde</option>
                    <option value="Cambodia" <?php echo ($countrySelect === 'Cambodia') ? 'selected' : ''; ?>>Cambodia</option>
                    <option value="Cameroon" <?php echo ($countrySelect === 'Cameroon') ? 'selected' : ''; ?>>Cameroon</option>
                    <option value="Canada" <?php echo ($countrySelect === 'Canada') ? 'selected' : ''; ?>>Canada</option>
                    <option value="Central African Republic" <?php echo ($countrySelect === 'Central African Republic') ? 'selected' : ''; ?>>Central African Republic</option>
                    <option value="Chad" <?php echo ($countrySelect === 'Chad') ? 'selected' : ''; ?>>Chad</option>
                    <option value="Chile" <?php echo ($countrySelect === 'Chile') ? 'selected' : ''; ?>>Chile</option>
                    <option value="China" <?php echo ($countrySelect === 'China') ? 'selected' : ''; ?>>China</option>
                    <option value="Colombia" <?php echo ($countrySelect === 'Colombia') ? 'selected' : ''; ?>>Colombia</option>
                    <option value="Comoros" <?php echo ($countrySelect === 'Comoros') ? 'selected' : ''; ?>>Comoros</option>
                    <option value="Congo, DRC" <?php echo ($countrySelect === 'Congo, DRC') ? 'selected' : ''; ?>>Congo, DRC</option>
                    <option value="Costa Rica" <?php echo ($countrySelect === 'Costa Rica') ? 'selected' : ''; ?>>Costa Rica</option>
                    <option value="Cote d`Ivoire" <?php echo ($countrySelect === 'Cote d`Ivoire') ? 'selected' : ''; ?>>Cote d`Ivoire</option>
                    <option value="Croatia" <?php echo ($countrySelect === 'Croatia') ? 'selected' : ''; ?>>Croatia</option>
                    <option value="Cuba" <?php echo ($countrySelect === 'Cuba') ? 'selected' : ''; ?>>Cuba</option>
                    <option value="Cyprus" <?php echo ($countrySelect === 'Cyprus') ? 'selected' : ''; ?>>Cyprus</option>
                    <option value="Czech Republic" <?php echo ($countrySelect === 'Czech Republic') ? 'selected' : ''; ?>>Czech Republic</option>
                    <option value="Denmark" <?php echo ($countrySelect === 'Denmark') ? 'selected' : ''; ?>>Denmark</option>
                    <option value="Djibouti" <?php echo ($countrySelect === 'Djibouti') ? 'selected' : ''; ?>>Djibouti</option>
                    <option value="Dominica" <?php echo ($countrySelect === 'Dominica') ? 'selected' : ''; ?>>Dominica</option>
                    <option value="Dominican Republic" <?php echo ($countrySelect === 'Dominican Republic') ? 'selected' : ''; ?>>Dominican Republic</option>
                    <option value="East Timor" <?php echo ($countrySelect === 'East Timor') ? 'selected' : ''; ?>>East Timor</option>
                    <option value="Ecuador" <?php echo ($countrySelect === 'Ecuador') ? 'selected' : ''; ?>>Ecuador</option>
                    <option value="Egypt" <?php echo ($countrySelect === 'Egypt') ? 'selected' : ''; ?>>Egypt</option>
                    <option value="El Salvador" <?php echo ($countrySelect === 'El Salvador') ? 'selected' : ''; ?>>El Salvador</option>
                    <option value="Equatorial Guinea" <?php echo ($countrySelect === 'Equatorial Guinea') ? 'selected' : ''; ?>>Equatorial Guinea</option>
                    <option value="Eritrea" <?php echo ($countrySelect === 'Eritrea') ? 'selected' : ''; ?>>Eritrea</option>
                    <option value="Estonia" <?php echo ($countrySelect === 'Estonia') ? 'selected' : ''; ?>>Estonia</option>
                    <option value="Eswatini" <?php echo ($countrySelect === 'Eswatini') ? 'selected' : ''; ?>>Eswatini</option>
                    <option value="Ethiopia" <?php echo ($countrySelect === 'Ethiopia') ? 'selected' : ''; ?>>Ethiopia</option>
                    <option value="Fiji" <?php echo ($countrySelect === 'Fiji') ? 'selected' : ''; ?>>Fiji</option>
                    <option value="Finland" <?php echo ($countrySelect === 'Finland') ? 'selected' : ''; ?>>Finland</option>
                    <option value="France" <?php echo ($countrySelect === 'France') ? 'selected' : ''; ?>>France</option>
                    <option value="Gabon" <?php echo ($countrySelect === 'Gabon') ? 'selected' : ''; ?>>Gabon</option>
                    <option value="Gambia" <?php echo ($countrySelect === 'Gambia') ? 'selected' : ''; ?>>Gambia</option>
                    <option value="Georgia" <?php echo ($countrySelect === 'Georgia') ? 'selected' : ''; ?>>Georgia</option>
                    <option value="Germany" <?php echo ($countrySelect === 'Germany') ? 'selected' : ''; ?>>Germany</option>
                    <option value="Ghana" <?php echo ($countrySelect === 'Ghana') ? 'selected' : ''; ?>>Ghana</option>
                    <option value="Greece" <?php echo ($countrySelect === 'Greece') ? 'selected' : ''; ?>>Greece</option>
                    <option value="Grenada" <?php echo ($countrySelect === 'Grenada') ? 'selected' : ''; ?>>Grenada</option>
                    <option value="Guatemala" <?php echo ($countrySelect === 'Guatemala') ? 'selected' : ''; ?>>Guatemala</option>
                    <option value="Guinea" <?php echo ($countrySelect === 'Guinea') ? 'selected' : ''; ?>>Guinea</option>
                    <option value="Guinea-Bissau" <?php echo ($countrySelect === 'Guinea-Bissau') ? 'selected' : ''; ?>>Guinea-Bissau</option>
                    <option value="Guyana" <?php echo ($countrySelect === 'Guyana') ? 'selected' : ''; ?>>Guyana</option>
                    <option value="Haiti" <?php echo ($countrySelect === 'Haiti') ? 'selected' : ''; ?>>Haiti</option>
                    <option value="Honduras" <?php echo ($countrySelect === 'Honduras') ? 'selected' : ''; ?>>Honduras</option>
                    <option value="Hungary" <?php echo ($countrySelect === 'Hungary') ? 'selected' : ''; ?>>Hungary</option>
                    <option value="Iceland" <?php echo ($countrySelect === 'Iceland') ? 'selected' : ''; ?>>Iceland</option>
                    <option value="India" <?php echo ($countrySelect === 'India') ? 'selected' : ''; ?>>India</option>
                    <option value="Indonesia" <?php echo ($countrySelect === 'Indonesia') ? 'selected' : ''; ?>>Indonesia</option>
                    <option value="Iran" <?php echo ($countrySelect === 'Iran') ? 'selected' : ''; ?>>Iran</option>
                    <option value="Iraq" <?php echo ($countrySelect === 'Iraq') ? 'selected' : ''; ?>>Iraq</option>
                    <option value="Ireland" <?php echo ($countrySelect === 'Ireland') ? 'selected' : ''; ?>>Ireland</option>
                    <option value="Israel" <?php echo ($countrySelect === 'Israel') ? 'selected' : ''; ?>>Israel</option>
                    <option value="Italy" <?php echo ($countrySelect === 'Italy') ? 'selected' : ''; ?>>Italy</option>
                    <option value="Jamaica" <?php echo ($countrySelect === 'Jamaica') ? 'selected' : ''; ?>>Jamaica</option>
                    <option value="Japan" <?php echo ($countrySelect === 'Japan') ? 'selected' : ''; ?>>Japan</option>
                    <option value="Jordan" <?php echo ($countrySelect === 'Jordan') ? 'selected' : ''; ?>>Jordan</option>
                    <option value="Kazakhstan" <?php echo ($countrySelect === 'Kazakhstan') ? 'selected' : ''; ?>>Kazakhstan</option>
                    <option value="Kenya" <?php echo ($countrySelect === 'Kenya') ? 'selected' : ''; ?>>Kenya</option>
                    <option value="Kiribati" <?php echo ($countrySelect === 'Kiribati') ? 'selected' : ''; ?>>Kiribati</option>
                    <option value="Korea, North" <?php echo ($countrySelect === 'Korea, North') ? 'selected' : ''; ?>>Korea, North</option>
                    <option value="Korea, South" <?php echo ($countrySelect === 'Korea, South') ? 'selected' : ''; ?>>Korea, South</option>
                    <option value="Kosovo" <?php echo ($countrySelect === 'Kosovo') ? 'selected' : ''; ?>>Kosovo</option>
                    <option value="Kuwait" <?php echo ($countrySelect === 'Kuwait') ? 'selected' : ''; ?>>Kuwait</option>
                    <option value="Kyrgyzstan" <?php echo ($countrySelect === 'Kyrgyzstan') ? 'selected' : ''; ?>>Kyrgyzstan</option>
                    <option value="Laos" <?php echo ($countrySelect === 'Laos') ? 'selected' : ''; ?>>Laos</option>
                    <option value="Latvia" <?php echo ($countrySelect === 'Latvia') ? 'selected' : ''; ?>>Latvia</option>
                    <option value="Lebanon" <?php echo ($countrySelect === 'Lebanon') ? 'selected' : ''; ?>>Lebanon</option>
                    <option value="Lesotho" <?php echo ($countrySelect === 'Lesotho') ? 'selected' : ''; ?>>Lesotho</option>
                    <option value="Liberia" <?php echo ($countrySelect === 'Liberia') ? 'selected' : ''; ?>>Liberia</option>
                    <option value="Libya" <?php echo ($countrySelect === 'Libya') ? 'selected' : ''; ?>>Libya</option>
                    <option value="Liechtenstein" <?php echo ($countrySelect === 'Liechtenstein') ? 'selected' : ''; ?>>Liechtenstein</option>
                    <option value="Lithuania" <?php echo ($countrySelect === 'Lithuania') ? 'selected' : ''; ?>>Lithuania</option>
                    <option value="Luxembourg" <?php echo ($countrySelect === 'Luxembourg') ? 'selected' : ''; ?>>Luxembourg</option>
                    <option value="Madagascar" <?php echo ($countrySelect === 'Madagascar') ? 'selected' : ''; ?>>Madagascar</option>
                    <option value="Malawi" <?php echo ($countrySelect === 'Malawi') ? 'selected' : ''; ?>>Malawi</option>
                    <option value="Malaysia" <?php echo ($countrySelect === 'Malaysia') ? 'selected' : ''; ?>>Malaysia</option>
                    <option value="Maldives" <?php echo ($countrySelect === 'Maldives') ? 'selected' : ''; ?>>Maldives</option>
                    <option value="Mali" <?php echo ($countrySelect === 'Mali') ? 'selected' : ''; ?>>Mali</option>
                    <option value="Malta" <?php echo ($countrySelect === 'Malta') ? 'selected' : ''; ?>>Malta</option>
                    <option value="Marshall Islands" <?php echo ($countrySelect === 'Marshall Islands') ? 'selected' : ''; ?>>Marshall Islands</option>
                    <option value="Mauritania" <?php echo ($countrySelect === 'Mauritania') ? 'selected' : ''; ?>>Mauritania</option>
                    <option value="Mauritius" <?php echo ($countrySelect === 'Mauritius') ? 'selected' : ''; ?>>Mauritius</option>
                    <option value="Mexico" <?php echo ($countrySelect === 'Mexico') ? 'selected' : ''; ?>>Mexico</option>
                    <option value="Micronesia" <?php echo ($countrySelect === 'Micronesia') ? 'selected' : ''; ?>>Micronesia</option>
                    <option value="Moldova" <?php echo ($countrySelect === 'Moldova') ? 'selected' : ''; ?>>Moldova</option>
                    <option value="Monaco" <?php echo ($countrySelect === 'Monaco') ? 'selected' : ''; ?>>Monaco</option>
                    <option value="Mongolia" <?php echo ($countrySelect === 'Mongolia') ? 'selected' : ''; ?>>Mongolia</option>
                    <option value="Montenegro" <?php echo ($countrySelect === 'Montenegro') ? 'selected' : ''; ?>>Montenegro</option>
                    <option value="Morocco" <?php echo ($countrySelect === 'Morocco') ? 'selected' : ''; ?>>Morocco</option>
                    <option value="Mozambique" <?php echo ($countrySelect === 'Mozambique') ? 'selected' : ''; ?>>Mozambique</option>
                    <option value="Myanmar (Burma)" <?php echo ($countrySelect === 'Myanmar (Burma)') ? 'selected' : ''; ?>>Myanmar (Burma)</option>
                    <option value="Namibia" <?php echo ($countrySelect === 'Namibia') ? 'selected' : ''; ?>>Namibia</option>
                    <option value="Nauru" <?php echo ($countrySelect === 'Nauru') ? 'selected' : ''; ?>>Nauru</option>
                    <option value="Nepal" <?php echo ($countrySelect === 'Nepal') ? 'selected' : ''; ?>>Nepal</option>
                    <option value="Netherlands" <?php echo ($countrySelect === 'Netherlands') ? 'selected' : ''; ?>>Netherlands</option>
                    <option value="New Zealand" <?php echo ($countrySelect === 'New Zealand') ? 'selected' : ''; ?>>New Zealand</option>
                    <option value="Nicaragua" <?php echo ($countrySelect === 'Nicaragua') ? 'selected' : ''; ?>>Nicaragua</option>
                    <option value="Niger" <?php echo ($countrySelect === 'Niger') ? 'selected' : ''; ?>>Niger</option>
                    <option value="Nigeria" <?php echo ($countrySelect === 'Nigeria') ? 'selected' : ''; ?>>Nigeria</option>
                    <option value="North Macedonia" <?php echo ($countrySelect === 'North Macedonia') ? 'selected' : ''; ?>>North Macedonia</option>
                    <option value="Norway" <?php echo ($countrySelect === 'Norway') ? 'selected' : ''; ?>>Norway</option>
                    <option value="Oman" <?php echo ($countrySelect === 'Oman') ? 'selected' : ''; ?>>Oman</option>
                    <option value="Pakistan" <?php echo ($countrySelect === 'Pakistan') ? 'selected' : ''; ?>>Pakistan</option>
                    <option value="Palau" <?php echo ($countrySelect === 'Palau') ? 'selected' : ''; ?>>Palau</option>
                    <option value="Panama" <?php echo ($countrySelect === 'Panama') ? 'selected' : ''; ?>>Panama</option>
                    <option value="Papua New Guinea" <?php echo ($countrySelect === 'Papua New Guinea') ? 'selected' : ''; ?>>Papua New Guinea</option>
                    <option value="Paraguay" <?php echo ($countrySelect === 'Paraguay') ? 'selected' : ''; ?>>Paraguay</option>
                    <option value="Peru" <?php echo ($countrySelect === 'Peru') ? 'selected' : ''; ?>>Peru</option>
                    <option value="Philippines" <?php echo ($countrySelect === 'Philippines') ? 'selected' : ''; ?>>Philippines</option>
                    <option value="Poland" <?php echo ($countrySelect === 'Poland') ? 'selected' : ''; ?>>Poland</option>
                    <option value="Portugal" <?php echo ($countrySelect === 'Portugal') ? 'selected' : ''; ?>>Portugal</option>
                    <option value="Qatar" <?php echo ($countrySelect === 'Qatar') ? 'selected' : ''; ?>>Qatar</option>
                    <option value="Romania" <?php echo ($countrySelect === 'Romania') ? 'selected' : ''; ?>>Romania</option>
                    <option value="Russia" <?php echo ($countrySelect === 'Russia') ? 'selected' : ''; ?>>Russia</option>
                    <option value="Rwanda" <?php echo ($countrySelect === 'Rwanda') ? 'selected' : ''; ?>>Rwanda</option>
                    <option value="Saint Kitts & N." <?php echo ($countrySelect === 'Saint Kitts & N.') ? 'selected' : ''; ?>>Saint Kitts & N.</option>
                    <option value="Saint Lucia" <?php echo ($countrySelect === 'Saint Lucia') ? 'selected' : ''; ?>>Saint Lucia</option>
                    <option value="Saint Vincent & the G." <?php echo ($countrySelect === 'Saint Vincent & the G.') ? 'selected' : ''; ?>>Saint Vincent & the G.</option>
                    <option value="Samoa" <?php echo ($countrySelect === 'Samoa') ? 'selected' : ''; ?>>Samoa</option>
                    <option value="San Marino" <?php echo ($countrySelect === 'San Marino') ? 'selected' : ''; ?>>San Marino</option>
                    <option value="Sao Tome & P." <?php echo ($countrySelect === 'Sao Tome & P.') ? 'selected' : ''; ?>>Sao Tome & P.</option>
                    <option value="Saudi Arabia" <?php echo ($countrySelect === 'Saudi Arabia') ? 'selected' : ''; ?>>Saudi Arabia</option>
                    <option value="Senegal" <?php echo ($countrySelect === 'Senegal') ? 'selected' : ''; ?>>Senegal</option>
                    <option value="Serbia" <?php echo ($countrySelect === 'Serbia') ? 'selected' : ''; ?>>Serbia</option>
                    <option value="Seychelles" <?php echo ($countrySelect === 'Seychelles') ? 'selected' : ''; ?>>Seychelles</option>
                    <option value="Sierra Leone" <?php echo ($countrySelect === 'Sierra Leone') ? 'selected' : ''; ?>>Sierra Leone</option>
                    <option value="Singapore" <?php echo ($countrySelect === 'Singapore') ? 'selected' : ''; ?>>Singapore</option>
                    <option value="Slovakia" <?php echo ($countrySelect === 'Slovakia') ? 'selected' : ''; ?>>Slovakia</option>
                    <option value="Slovenia" <?php echo ($countrySelect === 'Slovenia') ? 'selected' : ''; ?>>Slovenia</option>
                    <option value="Solomon Islands" <?php echo ($countrySelect === 'Solomon Islands') ? 'selected' : ''; ?>>Solomon Islands</option>
                    <option value="Somalia" <?php echo ($countrySelect === 'Somalia') ? 'selected' : ''; ?>>Somalia</option>
                    <option value="South Africa" <?php echo ($countrySelect === 'South Africa') ? 'selected' : ''; ?>>South Africa</option>
                    <option value="South Sudan" <?php echo ($countrySelect === 'South Sudan') ? 'selected' : ''; ?>>South Sudan</option>
                    <option value="Spain" <?php echo ($countrySelect === 'Spain') ? 'selected' : ''; ?>>Spain</option>
                    <option value="Sri Lanka" <?php echo ($countrySelect === 'Sri Lanka') ? 'selected' : ''; ?>>Sri Lanka</option>
                    <option value="Sudan" <?php echo ($countrySelect === 'Sudan') ? 'selected' : ''; ?>>Sudan</option>
                    <option value="Suriname" <?php echo ($countrySelect === 'Suriname') ? 'selected' : ''; ?>>Suriname</option>
                    <option value="Sweden" <?php echo ($countrySelect === 'Sweden') ? 'selected' : ''; ?>>Sweden</option>
                    <option value="Switzerland" <?php echo ($countrySelect === 'Switzerland') ? 'selected' : ''; ?>>Switzerland</option>
                    <option value="Syria" <?php echo ($countrySelect === 'Syria') ? 'selected' : ''; ?>>Syria</option>
                    <option value="Taiwan" <?php echo ($countrySelect === 'Taiwan') ? 'selected' : ''; ?>>Taiwan</option>
                    <option value="Tajikistan" <?php echo ($countrySelect === 'Tajikistan') ? 'selected' : ''; ?>>Tajikistan</option>
                    <option value="Tanzania" <?php echo ($countrySelect === 'Tanzania') ? 'selected' : ''; ?>>Tanzania</option>
                    <option value="Thailand" <?php echo ($countrySelect === 'Thailand') ? 'selected' : ''; ?>>Thailand</option>
                    <option value="Togo" <?php echo ($countrySelect === 'Togo') ? 'selected' : ''; ?>>Togo</option>
                    <option value="Tonga" <?php echo ($countrySelect === 'Tonga') ? 'selected' : ''; ?>>Tonga</option>
                    <option value="Trinidad & Tobago" <?php echo ($countrySelect === 'Trinidad & Tobago') ? 'selected' : ''; ?>>Trinidad & Tobago</option>
                    <option value="Tunisia" <?php echo ($countrySelect === 'Tunisia') ? 'selected' : ''; ?>>Tunisia</option>
                    <option value="Turkey" <?php echo ($countrySelect === 'Turkey') ? 'selected' : ''; ?>>Turkey</option>
                    <option value="Turkmenistan" <?php echo ($countrySelect === 'Turkmenistan') ? 'selected' : ''; ?>>Turkmenistan</option>
                    <option value="Tuvalu" <?php echo ($countrySelect === 'Tuvalu') ? 'selected' : ''; ?>>Tuvalu</option>
                    <option value="Uganda" <?php echo ($countrySelect === 'Uganda') ? 'selected' : ''; ?>>Uganda</option>
                    <option value="Ukraine" <?php echo ($countrySelect === 'Ukraine') ? 'selected' : ''; ?>>Ukraine</option> 
                    <option value="United Arab Emirates" <?php echo ($countrySelect === 'United Arab Emirates') ? 'selected' : ''; ?>>United Arab Emirates</option>
                    <option value="United Kingdom (UK)" <?php echo ($countrySelect === 'United Kingdom (UK)') ? 'selected' : ''; ?>>United Kingdom (UK)</option>
                    <option value="United States (USA)" <?php echo ($countrySelect === 'United States (USA)') ? 'selected' : ''; ?>>United States (USA)</option>
                    <option value="Uruguay" <?php echo ($countrySelect === 'Uruguay') ? 'selected' : ''; ?>>Uruguay</option>
                    <option value="Uzbekistan" <?php echo ($countrySelect === 'Uzbekistan') ? 'selected' : ''; ?>>Uzbekistan</option>
                    <option value="Vanuatu" <?php echo ($countrySelect === 'Vanuatu') ? 'selected' : ''; ?>>Vanuatu</option>
                    <option value="Vatican City" <?php echo ($countrySelect === 'Vatican City') ? 'selected' : ''; ?>>Vatican City</option>
                    <option value="Venezuela" <?php echo ($countrySelect === 'Venezuela') ? 'selected' : ''; ?>>Venezuela</option>
                    <option value="Vietnam" <?php echo ($countrySelect === 'Vietnam') ? 'selected' : ''; ?>>Vietnam</option>
                    <option value="Yemen" <?php echo ($countrySelect === 'Yemen') ? 'selected' : ''; ?>>Yemen</option>
                    <option value="Zambia" <?php echo ($countrySelect === 'Zambia') ? 'selected' : ''; ?>>Zambia</option>
                    <option value="Zimbabwe" <?php echo ($countrySelect === 'Zimbabwe') ? 'selected' : ''; ?>>Zimbabwe</option>
                    <!-- Add more options as needed -->
                  </select>
                </div>
                  <div class="inp-box">
                    <input id="password" type="password" name="pass" required="required">
                    <span>Password</span>
                    <i id="eye-icon" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility()"></i>
                  </div>
                  <div class="inp-box">
                    <input id="password2" type="password" name="confirm_pass" required="required">
                    <span>Confirm Password</span>
                    <i id="eye-icon2" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility2()"></i>
                  </div>
                  <div class="inp-box">
                    <input type="text" name="referral_code" value="<?php echo htmlspecialchars($referrer_code ?? ''); ?>">
                    <span>Referral code (optional)</span>
                  </div>

                <input class="submit-btn" type="submit" value="Register&nbsp;account">
                <p>Already have an account? <a href="affiliateLogin.php">Sign in.</a></p>
              </form>
          </div>
      </div>
      <div class="signupDescription">
          <img src="images/affiliateSignup.jpg" alt="sign up description">
          <p>Welcome to the BeMula affiliate program! We're thrilled to have you on board. Your participation is crucial to our success, and we're excited to embark on this journey together. Let's achieve great things and grow our community with your valuable contributions.</p>
      </div>
  </div>

  <script src="scripts/styles.js"></script>
</body>
</html>