<?php

// Fetch user information
$stmt = $conn->prepare("SELECT country FROM s_users WHERE user_id = ?");
$stmt->bind_param("i", $affiliate_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $country = $row['country'];
}

// Set default values for currency, capital, and countryFlag
$currency = 'USD';
$capital = 2;
$countryFlag = "Kenya flag.png";

// Country-specific values
if ($country) { // Check if $country is not null
    switch ($country) {
        case 'Kenya':
            $currency = 'KES';
            $capital = 200;
            $countryFlag = "Kenya flag.png";
            break;
        case 'Rwanda':
            $currency = 'RWF';
            $capital = 2150;
            $countryFlag = "Rwanda flag.png";
            break;
        case 'Uganda':
            $currency = 'UGX';
            $capital = 5690;
            $countryFlag = "Uganda flag.png";
            break;
        case 'South Africa':
            $currency = 'ZAR';
            $capital = 30;
            $countryFlag = "South Africa flag.png";
            break;
        case 'Tanzania':
            $currency = 'TZS';
            $capital = 4070;
            $countryFlag = "Tanzania flag.png";
            break;
        case 'Nigeria':
            $currency = 'NGN';
            $capital = 2610;
            $countryFlag = "Nigeria flag.png";
            break;
        case 'India':
            $currency = 'INR';
            $capital = 140;
            $countryFlag = "India flag.png";
            break;
        case 'Saudi Arabia':
            $currency = 'SAR';
            $capital = 7;
            $countryFlag = "Saudi Arabia flag.png";
            break;
        case 'Taiwan':
            $currency = 'TWD';
            $capital = 60;
            $countryFlag = "Taiwan flag.png";
            break;
    }
}

$requiredCapital = $capital;
?>