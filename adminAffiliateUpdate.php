<?php
include 'connection.php';

$error = "";
$username = "";
$id = $_GET['updateid'];

// Fetch current user details
if (isset($id)) {
    $sql = "SELECT first_name, second_name, username, phone, email, country, additionals_balance, spin_balance, trivia_balance, youtube_balance, tiktok_balance, memes_balance, ads_balance, referrer_id, spin_status, trivia_status, youtube_status, tiktok_status, memes_status, ads_status FROM s_users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // Bind the user ID to the query
        $stmt->bind_param("i", $id);
        
        // Execute the query
        $stmt->execute();
        
        // Bind the result to variables
        $stmt->bind_result($first_name, $last_name, $username, $phone, $email, $country, $additionals_balance, $spin_balance, $trivia_balance, $youtube_balance, $tiktok_balance, $memes_balance, $ads_balance, $referrer_id, $spin_status, $trivia_status, $youtube_status, $tiktok_status, $memes_status, $ads_status);
        
        // Fetch the result
        $stmt->fetch();
        
        // Close the statement
        $stmt->close();
    } else {
        $error = "Error preparing statement: " . $conn->error;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $first_name = strtoupper($_POST['fname']);
  $last_name = strtoupper($_POST['lname']);
  $username = $_POST['username'];
  $phone = $_POST['number'];
  $email = base64_encode($_POST['mail']);
  $country = $_POST['country'];
  $additionals_balance = $_POST['addits_balance'];
  $spin_balance = $_POST['spn_balance'];
  $trivia_balance = $_POST['trv_balance'];
  $youtube_balance = $_POST['ytbe_balance'];
  $tiktok_balance = $_POST['tktk_balance'];
  $memes_balance = $_POST['mms_balance'];
  $ads_balance = $_POST['ad_balance'];
  $referrer_id = $_POST['reffrr_id'];
  $spin_status = $_POST['spn_status'];
  $trivia_status = $_POST['trv_status'];
  $youtube_status = $_POST['ytbe_status'];
  $tiktok_status = $_POST['tktk_status'];
  $memes_status = $_POST['mms_status'];
  $ads_status = $_POST['ad_status'];
    
  // Prepare the SQL statement for updating user data
  $sql = "UPDATE s_users SET first_name = ?, second_name = ?, username = ?, phone = ?, email = ?, country = ?, additionals_balance = ?, spin_balance = ?, trivia_balance = ?, youtube_balance = ?, tiktok_balance = ?, memes_balance = ?, ads_balance = ?, referrer_id = ?, spin_status = ?, trivia_status = ?, youtube_status = ?, tiktok_status = ?, memes_status = ?, ads_status = ? WHERE user_id = ?";
  $stmt = $conn->prepare($sql);
  
  if ($stmt) {
    // Bind the new values to the query
    $stmt->bind_param("ssssssdddddddiiiiiiii", $first_name, $last_name, $username, $phone, $email, $country, $additionals_balance, $spin_balance, $trivia_balance, $youtube_balance, $tiktok_balance, $memes_balance, $ads_balance, $referrer_id, $spin_status, $trivia_status, $youtube_status, $tiktok_status, $memes_status, $ads_status, $id);
    
    // Execute the statement
    if ($stmt->execute()) {
        header("Location: adminAffiliateUsers.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
    
    // Close the statement
    $stmt->close();
  } else {
    $error = "Error preparing statement: " . $conn->error;
  }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Update user~be.trades</title>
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
      <h1>Update existing user</h1>
      <p>User's credentials</p>
      <div class="sign-up admin">
          <?php if (!empty($error)): ?>
              <div class="error-message">
                  <?php echo $error; ?>
              </div>
          <?php endif; ?>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="text" name="fname" value="<?php echo htmlspecialchars($first_name ?? ''); ?>" required>
              <span>First Name</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="text" name="lname" value="<?php echo htmlspecialchars($last_name ?? ''); ?>" required>
              <span>Last Name</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="text" name="username"  value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
              <span>Username</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="text" name="number"  value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
              <span>Phone</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <select id="countrySelect" name="country" required>
              <option value="">--Select their country--</option>
              <option value="Afghanistan" <?php echo ($country === 'Afghanistan') ? 'selected' : ''; ?>>Afghanistan</option>
              <option value="Albania" <?php echo ($country === 'Albania') ? 'selected' : ''; ?>>Albania</option>
              <option value="Algeria" <?php echo ($country === 'Algeria') ? 'selected' : ''; ?>>Algeria</option>
              <option value="Andorra" <?php echo ($country === 'Andorra') ? 'selected' : ''; ?>>Andorra</option>
              <option value="Angola" <?php echo ($country === 'Angola') ? 'selected' : ''; ?>>Angola</option>
              <option value="Antigua & Barbuda" <?php echo ($country === 'Antigua & Barbuda') ? 'selected' : ''; ?>>Antigua & Barbuda</option>
              <option value="Argentina" <?php echo ($country === 'Argentina') ? 'selected' : ''; ?>>Argentina</option>
              <option value="Armenia" <?php echo ($country === 'Armenia') ? 'selected' : ''; ?>>Armenia</option>
              <option value="Australia" <?php echo ($country === 'Australia') ? 'selected' : ''; ?>>Australia</option>
              <option value="Austria" <?php echo ($country === 'Austria') ? 'selected' : ''; ?>>Austria</option>
              <option value="Azerbaijan" <?php echo ($country === 'Azerbaijan') ? 'selected' : ''; ?>>Azerbaijan</option>
              <option value="Bahamas" <?php echo ($country === 'Bahamas') ? 'selected' : ''; ?>>Bahamas</option>
              <option value="Bahrain" <?php echo ($country === 'Bahrain') ? 'selected' : ''; ?>>Bahrain</option>
              <option value="Bangladesh" <?php echo ($country === 'Bangladesh') ? 'selected' : ''; ?>>Bangladesh</option>
              <option value="Barbados" <?php echo ($country === 'Barbados') ? 'selected' : ''; ?>>Barbados</option>
              <option value="Belarus" <?php echo ($country === 'Belarus') ? 'selected' : ''; ?>>Belarus</option>
              <option value="Belgium" <?php echo ($country === 'Belgium') ? 'selected' : ''; ?>>Belgium</option>
              <option value="Belize" <?php echo ($country === 'Belize') ? 'selected' : ''; ?>>Belize</option>
              <option value="Benin" <?php echo ($country === 'Benin') ? 'selected' : ''; ?>>Benin</option>
              <option value="Bhutan" <?php echo ($country === 'Bhutan') ? 'selected' : ''; ?>>Bhutan</option>
              <option value="Bolivia" <?php echo ($country === 'Bolivia') ? 'selected' : ''; ?>>Bolivia</option>
              <option value="Bosnia & Herzegovina" <?php echo ($country === 'Bosnia & Herzegovina') ? 'selected' : ''; ?>>Bosnia & Herzegovina</option>
              <option value="Botswana" <?php echo ($country === 'Botswana') ? 'selected' : ''; ?>>Botswana</option>
              <option value="Brazil" <?php echo ($country === 'Brazil') ? 'selected' : ''; ?>>Brazil</option>
              <option value="Brunei" <?php echo ($country === 'Brunei') ? 'selected' : ''; ?>>Brunei</option>
              <option value="Bulgaria" <?php echo ($country === 'Bulgaria') ? 'selected' : ''; ?>>Bulgaria</option>
              <option value="Burkina Faso" <?php echo ($country === 'Burkina Faso') ? 'selected' : ''; ?>>Burkina Faso</option>
              <option value="Burundi" <?php echo ($country === 'Burundi') ? 'selected' : ''; ?>>Burundi</option>
              <option value="Cabo Verde" <?php echo ($country === 'Cabo Verde') ? 'selected' : ''; ?>>Cabo Verde</option>
              <option value="Cambodia" <?php echo ($country === 'Cambodia') ? 'selected' : ''; ?>>Cambodia</option>
              <option value="Cameroon" <?php echo ($country === 'Cameroon') ? 'selected' : ''; ?>>Cameroon</option>
              <option value="Canada" <?php echo ($country === 'Canada') ? 'selected' : ''; ?>>Canada</option>
              <option value="Central African Republic" <?php echo ($country === 'Central African Republic') ? 'selected' : ''; ?>>Central African Republic</option>
              <option value="Chad" <?php echo ($country === 'Chad') ? 'selected' : ''; ?>>Chad</option>
              <option value="Chile" <?php echo ($country === 'Chile') ? 'selected' : ''; ?>>Chile</option>
              <option value="China" <?php echo ($country === 'China') ? 'selected' : ''; ?>>China</option>
              <option value="Colombia" <?php echo ($country === 'Colombia') ? 'selected' : ''; ?>>Colombia</option>
              <option value="Comoros" <?php echo ($country === 'Comoros') ? 'selected' : ''; ?>>Comoros</option>
              <option value="Congo, DRC" <?php echo ($country === 'Congo, DRC') ? 'selected' : ''; ?>>Congo, DRC</option>
              <option value="Costa Rica" <?php echo ($country === 'Costa Rica') ? 'selected' : ''; ?>>Costa Rica</option>
              <option value="Cote d`Ivoire" <?php echo ($country === 'Cote d`Ivoire') ? 'selected' : ''; ?>>Cote d`Ivoire</option>
              <option value="Croatia" <?php echo ($country === 'Croatia') ? 'selected' : ''; ?>>Croatia</option>
              <option value="Cuba" <?php echo ($country === 'Cuba') ? 'selected' : ''; ?>>Cuba</option>
              <option value="Cyprus" <?php echo ($country === 'Cyprus') ? 'selected' : ''; ?>>Cyprus</option>
              <option value="Czech Republic" <?php echo ($country === 'Czech Republic') ? 'selected' : ''; ?>>Czech Republic</option>
              <option value="Denmark" <?php echo ($country === 'Denmark') ? 'selected' : ''; ?>>Denmark</option>
              <option value="Djibouti" <?php echo ($country === 'Djibouti') ? 'selected' : ''; ?>>Djibouti</option>
              <option value="Dominica" <?php echo ($country === 'Dominica') ? 'selected' : ''; ?>>Dominica</option>
              <option value="Dominican Republic" <?php echo ($country === 'Dominican Republic') ? 'selected' : ''; ?>>Dominican Republic</option>
              <option value="East Timor" <?php echo ($country === 'East Timor') ? 'selected' : ''; ?>>East Timor</option>
              <option value="Ecuador" <?php echo ($country === 'Ecuador') ? 'selected' : ''; ?>>Ecuador</option>
              <option value="Egypt" <?php echo ($country === 'Egypt') ? 'selected' : ''; ?>>Egypt</option>
              <option value="El Salvador" <?php echo ($country === 'El Salvador') ? 'selected' : ''; ?>>El Salvador</option>
              <option value="Equatorial Guinea" <?php echo ($country === 'Equatorial Guinea') ? 'selected' : ''; ?>>Equatorial Guinea</option>
              <option value="Eritrea" <?php echo ($country === 'Eritrea') ? 'selected' : ''; ?>>Eritrea</option>
              <option value="Estonia" <?php echo ($country === 'Estonia') ? 'selected' : ''; ?>>Estonia</option>
              <option value="Eswatini" <?php echo ($country === 'Eswatini') ? 'selected' : ''; ?>>Eswatini</option>
              <option value="Ethiopia" <?php echo ($country === 'Ethiopia') ? 'selected' : ''; ?>>Ethiopia</option>
              <option value="Fiji" <?php echo ($country === 'Fiji') ? 'selected' : ''; ?>>Fiji</option>
              <option value="Finland" <?php echo ($country === 'Finland') ? 'selected' : ''; ?>>Finland</option>
              <option value="France" <?php echo ($country === 'France') ? 'selected' : ''; ?>>France</option>
              <option value="Gabon" <?php echo ($country === 'Gabon') ? 'selected' : ''; ?>>Gabon</option>
              <option value="Gambia" <?php echo ($country === 'Gambia') ? 'selected' : ''; ?>>Gambia</option>
              <option value="Georgia" <?php echo ($country === 'Georgia') ? 'selected' : ''; ?>>Georgia</option>
              <option value="Germany" <?php echo ($country === 'Germany') ? 'selected' : ''; ?>>Germany</option>
              <option value="Ghana" <?php echo ($country === 'Ghana') ? 'selected' : ''; ?>>Ghana</option>
              <option value="Greece" <?php echo ($country === 'Greece') ? 'selected' : ''; ?>>Greece</option>
              <option value="Grenada" <?php echo ($country === 'Grenada') ? 'selected' : ''; ?>>Grenada</option>
              <option value="Guatemala" <?php echo ($country === 'Guatemala') ? 'selected' : ''; ?>>Guatemala</option>
              <option value="Guinea" <?php echo ($country === 'Guinea') ? 'selected' : ''; ?>>Guinea</option>
              <option value="Guinea-Bissau" <?php echo ($country === 'Guinea-Bissau') ? 'selected' : ''; ?>>Guinea-Bissau</option>
              <option value="Guyana" <?php echo ($country === 'Guyana') ? 'selected' : ''; ?>>Guyana</option>
              <option value="Haiti" <?php echo ($country === 'Haiti') ? 'selected' : ''; ?>>Haiti</option>
              <option value="Honduras" <?php echo ($country === 'Honduras') ? 'selected' : ''; ?>>Honduras</option>
              <option value="Hungary" <?php echo ($country === 'Hungary') ? 'selected' : ''; ?>>Hungary</option>
              <option value="Iceland" <?php echo ($country === 'Iceland') ? 'selected' : ''; ?>>Iceland</option>
              <option value="India" <?php echo ($country === 'India') ? 'selected' : ''; ?>>India</option>
              <option value="Indonesia" <?php echo ($country === 'Indonesia') ? 'selected' : ''; ?>>Indonesia</option>
              <option value="Iran" <?php echo ($country === 'Iran') ? 'selected' : ''; ?>>Iran</option>
              <option value="Iraq" <?php echo ($country === 'Iraq') ? 'selected' : ''; ?>>Iraq</option>
              <option value="Ireland" <?php echo ($country === 'Ireland') ? 'selected' : ''; ?>>Ireland</option>
              <option value="Israel" <?php echo ($country === 'Israel') ? 'selected' : ''; ?>>Israel</option>
              <option value="Italy" <?php echo ($country === 'Italy') ? 'selected' : ''; ?>>Italy</option>
              <option value="Jamaica" <?php echo ($country === 'Jamaica') ? 'selected' : ''; ?>>Jamaica</option>
              <option value="Japan" <?php echo ($country === 'Japan') ? 'selected' : ''; ?>>Japan</option>
              <option value="Jordan" <?php echo ($country === 'Jordan') ? 'selected' : ''; ?>>Jordan</option>
              <option value="Kazakhstan" <?php echo ($country === 'Kazakhstan') ? 'selected' : ''; ?>>Kazakhstan</option>
              <option value="Kenya" <?php echo ($country === 'Kenya') ? 'selected' : ''; ?>>Kenya</option>
              <option value="Kiribati" <?php echo ($country === 'Kiribati') ? 'selected' : ''; ?>>Kiribati</option>
              <option value="Korea, North" <?php echo ($country === 'Korea, North') ? 'selected' : ''; ?>>Korea, North</option>
              <option value="Korea, South" <?php echo ($country === 'Korea, South') ? 'selected' : ''; ?>>Korea, South</option>
              <option value="Kosovo" <?php echo ($country === 'Kosovo') ? 'selected' : ''; ?>>Kosovo</option>
              <option value="Kuwait" <?php echo ($country === 'Kuwait') ? 'selected' : ''; ?>>Kuwait</option>
              <option value="Kyrgyzstan" <?php echo ($country === 'Kyrgyzstan') ? 'selected' : ''; ?>>Kyrgyzstan</option>
              <option value="Laos" <?php echo ($country === 'Laos') ? 'selected' : ''; ?>>Laos</option>
              <option value="Latvia" <?php echo ($country === 'Latvia') ? 'selected' : ''; ?>>Latvia</option>
              <option value="Lebanon" <?php echo ($country === 'Lebanon') ? 'selected' : ''; ?>>Lebanon</option>
              <option value="Lesotho" <?php echo ($country === 'Lesotho') ? 'selected' : ''; ?>>Lesotho</option>
              <option value="Liberia" <?php echo ($country === 'Liberia') ? 'selected' : ''; ?>>Liberia</option>
              <option value="Libya" <?php echo ($country === 'Libya') ? 'selected' : ''; ?>>Libya</option>
              <option value="Liechtenstein" <?php echo ($country === 'Liechtenstein') ? 'selected' : ''; ?>>Liechtenstein</option>
              <option value="Lithuania" <?php echo ($country === 'Lithuania') ? 'selected' : ''; ?>>Lithuania</option>
              <option value="Luxembourg" <?php echo ($country === 'Luxembourg') ? 'selected' : ''; ?>>Luxembourg</option>
              <option value="Madagascar" <?php echo ($country === 'Madagascar') ? 'selected' : ''; ?>>Madagascar</option>
              <option value="Malawi" <?php echo ($country === 'Malawi') ? 'selected' : ''; ?>>Malawi</option>
              <option value="Malaysia" <?php echo ($country === 'Malaysia') ? 'selected' : ''; ?>>Malaysia</option>
              <option value="Maldives" <?php echo ($country === 'Maldives') ? 'selected' : ''; ?>>Maldives</option>
              <option value="Mali" <?php echo ($country === 'Mali') ? 'selected' : ''; ?>>Mali</option>
              <option value="Malta" <?php echo ($country === 'Malta') ? 'selected' : ''; ?>>Malta</option>
              <option value="Marshall Islands" <?php echo ($country === 'Marshall Islands') ? 'selected' : ''; ?>>Marshall Islands</option>
              <option value="Mauritania" <?php echo ($country === 'Mauritania') ? 'selected' : ''; ?>>Mauritania</option>
              <option value="Mauritius" <?php echo ($country === 'Mauritius') ? 'selected' : ''; ?>>Mauritius</option>
              <option value="Mexico" <?php echo ($country === 'Mexico') ? 'selected' : ''; ?>>Mexico</option>
              <option value="Micronesia" <?php echo ($country === 'Micronesia') ? 'selected' : ''; ?>>Micronesia</option>
              <option value="Moldova" <?php echo ($country === 'Moldova') ? 'selected' : ''; ?>>Moldova</option>
              <option value="Monaco" <?php echo ($country === 'Monaco') ? 'selected' : ''; ?>>Monaco</option>
              <option value="Mongolia" <?php echo ($country === 'Mongolia') ? 'selected' : ''; ?>>Mongolia</option>
              <option value="Montenegro" <?php echo ($country === 'Montenegro') ? 'selected' : ''; ?>>Montenegro</option>
              <option value="Morocco" <?php echo ($country === 'Morocco') ? 'selected' : ''; ?>>Morocco</option>
              <option value="Mozambique" <?php echo ($country === 'Mozambique') ? 'selected' : ''; ?>>Mozambique</option>
              <option value="Myanmar (Burma)" <?php echo ($country === 'Myanmar (Burma)') ? 'selected' : ''; ?>>Myanmar (Burma)</option>
              <option value="Namibia" <?php echo ($country === 'Namibia') ? 'selected' : ''; ?>>Namibia</option>
              <option value="Nauru" <?php echo ($country === 'Nauru') ? 'selected' : ''; ?>>Nauru</option>
              <option value="Nepal" <?php echo ($country === 'Nepal') ? 'selected' : ''; ?>>Nepal</option>
              <option value="Netherlands" <?php echo ($country === 'Netherlands') ? 'selected' : ''; ?>>Netherlands</option>
              <option value="New Zealand" <?php echo ($country === 'New Zealand') ? 'selected' : ''; ?>>New Zealand</option>
              <option value="Nicaragua" <?php echo ($country === 'Nicaragua') ? 'selected' : ''; ?>>Nicaragua</option>
              <option value="Niger" <?php echo ($country === 'Niger') ? 'selected' : ''; ?>>Niger</option>
              <option value="Nigeria" <?php echo ($country === 'Nigeria') ? 'selected' : ''; ?>>Nigeria</option>
              <option value="North Macedonia" <?php echo ($country === 'North Macedonia') ? 'selected' : ''; ?>>North Macedonia</option>
              <option value="Norway" <?php echo ($country === 'Norway') ? 'selected' : ''; ?>>Norway</option>
              <option value="Oman" <?php echo ($country === 'Oman') ? 'selected' : ''; ?>>Oman</option>
              <option value="Pakistan" <?php echo ($country === 'Pakistan') ? 'selected' : ''; ?>>Pakistan</option>
              <option value="Palau" <?php echo ($country === 'Palau') ? 'selected' : ''; ?>>Palau</option>
              <option value="Panama" <?php echo ($country === 'Panama') ? 'selected' : ''; ?>>Panama</option>
              <option value="Papua New Guinea" <?php echo ($country === 'Papua New Guinea') ? 'selected' : ''; ?>>Papua New Guinea</option>
              <option value="Paraguay" <?php echo ($country === 'Paraguay') ? 'selected' : ''; ?>>Paraguay</option>
              <option value="Peru" <?php echo ($country === 'Peru') ? 'selected' : ''; ?>>Peru</option>
              <option value="Philippines" <?php echo ($country === 'Philippines') ? 'selected' : ''; ?>>Philippines</option>
              <option value="Poland" <?php echo ($country === 'Poland') ? 'selected' : ''; ?>>Poland</option>
              <option value="Portugal" <?php echo ($country === 'Portugal') ? 'selected' : ''; ?>>Portugal</option>
              <option value="Qatar" <?php echo ($country === 'Qatar') ? 'selected' : ''; ?>>Qatar</option>
              <option value="Romania" <?php echo ($country === 'Romania') ? 'selected' : ''; ?>>Romania</option>
              <option value="Russia" <?php echo ($country === 'Russia') ? 'selected' : ''; ?>>Russia</option>
              <option value="Rwanda" <?php echo ($country === 'Rwanda') ? 'selected' : ''; ?>>Rwanda</option>
              <option value="Saint Kitts & N." <?php echo ($country === 'Saint Kitts & N.') ? 'selected' : ''; ?>>Saint Kitts & N.</option>
              <option value="Saint Lucia" <?php echo ($country === 'Saint Lucia') ? 'selected' : ''; ?>>Saint Lucia</option>
              <option value="Saint Vincent & the G." <?php echo ($country === 'Saint Vincent & the G.') ? 'selected' : ''; ?>>Saint Vincent & the G.</option>
              <option value="Samoa" <?php echo ($country === 'Samoa') ? 'selected' : ''; ?>>Samoa</option>
              <option value="San Marino" <?php echo ($country === 'San Marino') ? 'selected' : ''; ?>>San Marino</option>
              <option value="Sao Tome & P." <?php echo ($country === 'Sao Tome & P.') ? 'selected' : ''; ?>>Sao Tome & P.</option>
              <option value="Saudi Arabia" <?php echo ($country === 'Saudi Arabia') ? 'selected' : ''; ?>>Saudi Arabia</option>
              <option value="Senegal" <?php echo ($country === 'Senegal') ? 'selected' : ''; ?>>Senegal</option>
              <option value="Serbia" <?php echo ($country === 'Serbia') ? 'selected' : ''; ?>>Serbia</option>
              <option value="Seychelles" <?php echo ($country === 'Seychelles') ? 'selected' : ''; ?>>Seychelles</option>
              <option value="Sierra Leone" <?php echo ($country === 'Sierra Leone') ? 'selected' : ''; ?>>Sierra Leone</option>
              <option value="Singapore" <?php echo ($country === 'Singapore') ? 'selected' : ''; ?>>Singapore</option>
              <option value="Slovakia" <?php echo ($country === 'Slovakia') ? 'selected' : ''; ?>>Slovakia</option>
              <option value="Slovenia" <?php echo ($country === 'Slovenia') ? 'selected' : ''; ?>>Slovenia</option>
              <option value="Solomon Islands" <?php echo ($country === 'Solomon Islands') ? 'selected' : ''; ?>>Solomon Islands</option>
              <option value="Somalia" <?php echo ($country === 'Somalia') ? 'selected' : ''; ?>>Somalia</option>
              <option value="South Africa" <?php echo ($country === 'South Africa') ? 'selected' : ''; ?>>South Africa</option>
              <option value="South Sudan" <?php echo ($country === 'South Sudan') ? 'selected' : ''; ?>>South Sudan</option>
              <option value="Spain" <?php echo ($country === 'Spain') ? 'selected' : ''; ?>>Spain</option>
              <option value="Sri Lanka" <?php echo ($country === 'Sri Lanka') ? 'selected' : ''; ?>>Sri Lanka</option>
              <option value="Sudan" <?php echo ($country === 'Sudan') ? 'selected' : ''; ?>>Sudan</option>
              <option value="Suriname" <?php echo ($country === 'Suriname') ? 'selected' : ''; ?>>Suriname</option>
              <option value="Sweden" <?php echo ($country === 'Sweden') ? 'selected' : ''; ?>>Sweden</option>
              <option value="Switzerland" <?php echo ($country === 'Switzerland') ? 'selected' : ''; ?>>Switzerland</option>
              <option value="Syria" <?php echo ($country === 'Syria') ? 'selected' : ''; ?>>Syria</option>
              <option value="Taiwan" <?php echo ($country === 'Taiwan') ? 'selected' : ''; ?>>Taiwan</option>
              <option value="Tajikistan" <?php echo ($country === 'Tajikistan') ? 'selected' : ''; ?>>Tajikistan</option>
              <option value="Tanzania" <?php echo ($country === 'Tanzania') ? 'selected' : ''; ?>>Tanzania</option>
              <option value="Thailand" <?php echo ($country === 'Thailand') ? 'selected' : ''; ?>>Thailand</option>
              <option value="Togo" <?php echo ($country === 'Togo') ? 'selected' : ''; ?>>Togo</option>
              <option value="Tonga" <?php echo ($country === 'Tonga') ? 'selected' : ''; ?>>Tonga</option>
              <option value="Trinidad & Tobago" <?php echo ($country === 'Trinidad & Tobago') ? 'selected' : ''; ?>>Trinidad & Tobago</option>
              <option value="Tunisia" <?php echo ($country === 'Tunisia') ? 'selected' : ''; ?>>Tunisia</option>
              <option value="Turkey" <?php echo ($country === 'Turkey') ? 'selected' : ''; ?>>Turkey</option>
              <option value="Turkmenistan" <?php echo ($country === 'Turkmenistan') ? 'selected' : ''; ?>>Turkmenistan</option>
              <option value="Tuvalu" <?php echo ($country === 'Tuvalu') ? 'selected' : ''; ?>>Tuvalu</option>
              <option value="Uganda" <?php echo ($country === 'Uganda') ? 'selected' : ''; ?>>Uganda</option>
              <option value="Ukraine" <?php echo ($country === 'Ukraine') ? 'selected' : ''; ?>>Ukraine</option>
              <option value="United Arab Emirates" <?php echo ($country === 'United Arab Emirates') ? 'selected' : ''; ?>>United Arab Emirates</option>
              <option value="United Kingdom (UK)" <?php echo ($country === 'United Kingdom (UK)') ? 'selected' : ''; ?>>United Kingdom (UK)</option>
              <option value="United States (USA)" <?php echo ($country === 'United States (USA)') ? 'selected' : ''; ?>>United States (USA)</option>
              <option value="Uruguay" <?php echo ($country === 'Uruguay') ? 'selected' : ''; ?>>Uruguay</option>
              <option value="Uzbekistan" <?php echo ($country === 'Uzbekistan') ? 'selected' : ''; ?>>Uzbekistan</option>
              <option value="Vanuatu" <?php echo ($country === 'Vanuatu') ? 'selected' : ''; ?>>Vanuatu</option>
              <option value="Vatican City" <?php echo ($country === 'Vatican City') ? 'selected' : ''; ?>>Vatican City</option>
              <option value="Venezuela" <?php echo ($country === 'Venezuela') ? 'selected' : ''; ?>>Venezuela</option>
              <option value="Vietnam" <?php echo ($country === 'Vietnam') ? 'selected' : ''; ?>>Vietnam</option>
              <option value="Yemen" <?php echo ($country === 'Yemen') ? 'selected' : ''; ?>>Yemen</option>
              <option value="Zambia" <?php echo ($country === 'Zambia') ? 'selected' : ''; ?>>Zambia</option>
              <option value="Zimbabwe" <?php echo ($country === 'Zimbabwe') ? 'selected' : ''; ?>>Zimbabwe</option>
              <!-- Add more options as needed -->
            </select>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="email" name="mail" value="<?php echo htmlspecialchars(base64_decode($email) ?? ''); ?>" required>
              <span>Email</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="addits_balance" value="<?php echo htmlspecialchars($additionals_balance ?? ''); ?>" required>
              <span>Additionals Balance</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="spn_balance" value="<?php echo htmlspecialchars($spin_balance ?? ''); ?>" required>
              <span>Spin Balance</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="trv_balance" value="<?php echo htmlspecialchars($trivia_balance ?? ''); ?>" required>
              <span>Trivia Balance</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="ytbe_balance" value="<?php echo htmlspecialchars($youtube_balance ?? ''); ?>" required>
              <span>Youtube Balance</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="tktk_balance" value="<?php echo htmlspecialchars($tiktok_balance ?? ''); ?>" required>
              <span>Tiktok Balance</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="mms_balance" value="<?php echo htmlspecialchars($memes_balance ?? ''); ?>" required>
              <span>Memes Balance</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="ad_balance" value="<?php echo htmlspecialchars($ads_balance ?? ''); ?>" required>
              <span>Ads Balance</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="reffrr_id" value="<?php echo htmlspecialchars($referrer_id ?? ''); ?>" required>
              <span>Referrer Id</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="spn_status" value="<?php echo htmlspecialchars($spin_status ?? ''); ?>" required>
              <span>Spin Status</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="trv_status" value="<?php echo htmlspecialchars($trivia_status?? ''); ?>" required>
              <span>Trivia Status</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="ytbe_status" value="<?php echo htmlspecialchars($youtube_status ?? ''); ?>" required>
              <span>Youtube Status</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="tktk_status" value="<?php echo htmlspecialchars($tiktok_status ?? ''); ?>" required>
              <span>Tiktok Status</span>
            </div>
          </div>
          <div class="mainUserBox">
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="mms_status" value="<?php echo htmlspecialchars($memes_status ?? ''); ?>" required>
              <span>Memes Status</span>
            </div>
            <div class="inp-box admin">
              <input autocomplete="off" type="number" name="ad_status" value="<?php echo htmlspecialchars($ads_status ?? ''); ?>" required>
              <span>Ads Status</span>
            </div>
          </div>
      </div>
      <div class="newUserBottom">
        <a href="adminSiteUsers.php">Go back</a>
        <input class="submit-btn" type="submit" value="Update">
      </div>
    </form>

    <!--footer section-->
    <footer>
        <div class="platform">
            <div class="platform-ih">
                <img src="images/betradeslogo.jpg" alt="Betrades Logo">
                <h1>BETRADES</h1>
            </div>
            <ul class="social-handles">
                <li><a class="Instagram" href="https://www.instagram.com/_be.trades" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a class="YouTube" href="https://www.youtube.com/@blessedemmanuel254" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                <li><a class="Email" href="mailto:betrades23@gmail.com"><i class="fa-solid fa-envelope"></i></a></li>
                <li><a class="Telegram" href="https://t.me/+254773029440" target="_blank"><i class="fa-brands fa-telegram"></i></a></li>
                <li><a class="WhatsAapp" href="https://wa.me/254773029440" target="_blank"><i class="fa-brands fa-whatsapp fa-2x"></i></a></li>  
            </ul>
            <div class="desc">
              <p>
                Our platform empowers traders and affiliates alike with cutting-edge tools, seamless user experiences, and unparalleled earning potential. Together, we bridge the gap between innovation and financial growth, fostering a community where every new person strengthens our mission. Let's continue to lead the charge in transforming lives and unlocking financial freedom. Thank you for your invaluable contributions—your leadership is the cornerstone of our success!
              </p>
            </div>
        </div>
        <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
    </footer>
    <script src="scripts/styles.js"></script>
  </body>
</html>