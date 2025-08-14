<?php
include 'affiliateDashConnect.php';

$error = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['stakeAmount'])) {
    $stakeAmount = number_format(floatval($_POST['stakeAmount'])); // Convert input to float for validation
    $minimumStake = $capital * 0.05;

    // Validation checks
    if ($stakeAmount < $minimumStake) {
        $error = "Minimum stake amount is $currency $minimumStake";
    } else if ($stakeAmount > $currentBalance) {
        $error = "Insufficient balance to stake $currency $stakeAmount";
    } else {
        // Deduct stake amount from additional earnings and set spin_status = 1
        $newAdditionalBalance = $additionalEarnings - $stakeAmount;
        $spin_status = 1;

        // Update the database
        $stmt = $conn->prepare("UPDATE s_users SET additionals_balance = ?, spin_status = ? WHERE user_id = ?");
        if ($stmt === false) {
            die('Prepare failed: ' . $conn->error);
        }
        $stmt->bind_param("dii", $newAdditionalBalance, $spin_status, $affiliate_user_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Retrieve user information from the database
$query = "SELECT spin_status, spin_balance FROM s_users WHERE user_id = ?";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die('Prepare failed: ' . $conn->error);
}

$stmt->bind_param("i", $affiliate_user_id);
$stmt->execute();
$stmt->bind_result($current_spin_status, $current_balance);
$stmt->fetch();
$stmt->close();

// Function to generate a random spin value
function generateRandomValue() {
    $values = [3000, 3570, 3600, 3770, 3800];
    return $values[array_rand($values)];
}

// Generate and store the spin value in session
if (!isset($_SESSION['value'])) {
    $_SESSION['value'] = generateRandomValue();
}
$rotationValue = $_SESSION['value'];

// Default messages and variables
$freeSpinStatus = 0;
$prize = 'FREE_SPIN'; // Default prize
$applauseMessage = 'Congratulations!';
$resultMessage = 'won';
$sanitizedCurrency = $currency ?? '';
$iconClass = 'crown';

// Assign prize based on the spin value
switch ($_SESSION['value']) {
    case 3000:
        $prize = intval($capital * 0.1);
        break;
    case 3570:
        $prize = intval($capital * 0.05);
        break;
    case 3600:
        $prize = 0;
        $applauseMessage = 'Ooohps!';
        $resultMessage = 'had bad luck, try again. You got';
        $iconClass = 'face-frown';
        break;
    case 3770:
        $prize = ''; // Free spin, no money prize
        $freeSpinStatus = 1; // Set free spin status
        $applauseMessage = 'Hoooray!';
        $resultMessage = 'got a FREE SPIN to try again. Click Spin again!';
        $sanitizedCurrency = '';
        break;
    case 3800:
        $prize = intval($capital * 0.15);
        break;
}

// Update spin button function based on spin status
$spinBtnFunction = ($current_spin_status == 1) ? "spinTheWheel($rotationValue)" : "spinsStatusAlert()";

// Handle AJAX POST request to update spin status and balance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'myFunction') {
    if ($freeSpinStatus === 1) {
        $current_spin_status = 1; // Allow free spin
    } else {
        $current_spin_status = 0; // Disable further spins
    }

    $new_balance = ($prize !== '' && is_numeric($prize)) ? $current_balance + $prize : $current_balance;

    // Update database
    $updateQuery = "UPDATE s_users SET spin_balance = ?, spin_status = ? WHERE user_id = ?";
    $stmt = $conn->prepare($updateQuery);
    if ($stmt === false) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("dii", $new_balance, $current_spin_status, $affiliate_user_id);
    if ($stmt->execute() === false) {
        die('Execute failed: ' . $stmt->error);
    }
    $stmt->close();

    // Clear session value after processing to reset the spin
    unset($_SESSION['value']);
    echo "Spin updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Betrades ¬ Spin and Win</title>
    <link rel="website icon" type="png" href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/Dashboard.css">
    <link rel="stylesheet" href="styles/dashMain.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
</head>
<body>
    <div class="loader"></div>
    <div id="popupMessage" class="popupMessage"><i class="fa-solid fa-circle-check"></i><p>Email submitted successfully!</p></div>
    <div id="codeCopyPopupMessage" class="popupMessage code-copy"><i class="fa-solid fa-circle-check"></i><p>Code copied to clipboard!</p></div>
    <div id="linkCopyPopupMessage" class="popupMessage link-copy"><i class="fa-solid fa-circle-check"></i><p>Link copied to clipboard!</p></div>
    <div id="duplicatePopupMessage" class="popupMessage duplicate"><i class="fa-solid fa-triangle-exclamation"></i><p>This email is already subscribed!</p></div>
    <div class="grid-container">
        <!-- Header -->
        <header class="header">
            <div class="menu-icon" onclick="toggleDashboardSmartSidebar()">
              <span class="material-icons-outlined">menu</span>
            </div>
            <div class="header-left">
              <span class="affiliateName">BE<span>MULA</span></span>
            </div>
            <div class="header-right">
              <?php echo $affUsername[0]; echo $affUsername[0]; ?>
            </div>
        </header> 
        <!-- End Header -->

        <!-- Sidebar -->
        <aside id="sidebar">
            <div class="sidebar-title">
                <div class="sidebar-brand">
                    <div class="company-logo">
                        <img src="images/betradeslogo.jpg">
                    </div>
                    <div class="company-name">
                        <p>BE<br>TRADES</p>
                    </div>
                </div>
                <span class="material-icons-outlined" onclick="toggleDashboardSmartSidebar()">close</span>
            </div>
            <ul class="sidebar-list">
                <div class="ulContainer">
                    <div class="ulMainlists">
                        <li>
                            <a href="Dashboard.php">
                                <div class="sideIcon">
                                    <i class="fa-solid fa-chart-column"></i>
                                    <p>Dashboard</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="question" onclick="toggleAnswer(this)" href="#">
                                <div class="sideIcon">
                                    <i class="fa-solid fa-circle-play"></i> 
                                    <p>Mentorship</p>
                                    <span class="arrow">▼</span>
                                </div>
                                <ul class="answer">
                                    <a href="dashboardFreeCourse.php"><li>Free&nbsp;Course</li></a>
                                    <a href="dashboardMentorship.php"><li>Mentorship&nbsp;Course</li></a>
                                </ul>
                            </a>
                        </li>
                        <li>
                            <a class="question" onclick="toggleAnswer(this)" href="#">
                                <div class="sideIcon">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <p>Forex</p>
                                    <span class="arrow">▼</span>
                                </div>
                                <ul class="answer">
                                    <a href="dashboardCharts.php"><li>Charts</li></a>
                                    <a href="dashboardPipsCalc.php"><li>Pips&nbsp;Calculator</li></a>
                                </ul>
                            </a>
                        </li>
                        <li>
                            <a href="dashboardAffiliateprograme.php">
                                <div class="sideIcon">
                                    <i class="fa-regular fa-circle-user"></i>
                                    <p>Affiliate</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="question" onclick="toggleAnswer(this)" href="#">
                                <div class="sideIcon">
                                    <i class="fa-solid fa-user-astronaut"></i>
                                    <p>Your&nbsp;Team</p>
                                    <span class="arrow">▼</span>
                                </div>
                                <ul class="answer">
                                    <a href="level1Earnings.php"><li>Level&nbsp;1</li></a>
                                    <a href="level2Earnings.php"><li>Level&nbsp;2</li></a>
                                    <a href="level3Earnings.php"><li>Level&nbsp;3</li></a>
                                </ul>
                            </a>
                        </li>
                        <li>
                            <a href="affiliateTriviaQuizes.php">
                                <div class="sideIcon">
                                    <i class="fa-solid fa-gauge-high"></i>
                                    <p>Trivia&nbsp;Questions</p>
                                </div>
                            </a>
                        </li>
                        <li class="active">
                            <a href="affiliateSpin&Win.php">
                                <div class="sideIcon">
                                  <i class="fa-solid fa-dharmachakra"></i>
                                  <p>Spin&nbsp;&&nbsp;Win</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="question" onclick="toggleAnswer(this)" href="#">
                                <div class="sideIcon">
                                    <i class="fa-regular fa-face-smile"></i>
                                    <p>Withdrawal</p>
                                    <span class="arrow">▼</span>
                                </div>
                                <ul class="answer">
                                    <a href="dashboardWithdraw.php"><li>Withdraw</li></a>
                                    <a href="withdrawalHistory.php"><li>Withdrawal&nbsp;History</li></a>
                                </ul>
                            </a>
                        </li>
                        <li>
                            <a href="dashboardContactUs.php">
                                <div class="sideIcon">
                                    <i class="fa-regular fa-address-book"></i>
                                    <p>Contact&nbsp;Us</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="dashboardFaqs.php">
                                <div class="sideIcon">
                                    <i class="fa-solid fa-hand"></i>
                                    <p>FAQs</p>
                                </div>
                            </a>
                        </li>
                    </div>
                    <li>
                        <a href="logout.php">
                            <div class="sideIcon">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <p>Logout</p>
                            </div> 
                        </a>
                    </li>
                </div>
            </ul>
        </aside>
        <!-- End Sidebar -->
        <div class="overlay" onclick="toggleDashboardSmartSidebar()" id="overlayDash"></div>

        <!-- Main -->
        <main class="main-container">
            <div class="dashHeader">
                <div class="dashHD">
                <p class="topHeader">Bemula</p>
                <p class="dashTitle">Spin & Win</p>
                </div>
                <i class="fa-solid fa-dharmachakra"></i>
            </div>
            <h1>Unlock your potential with our spin wheel. You can win up to <?php echo $currency?> <?php echo $capital * 10;?>.</h1>
            <section class="spinSection">
                <div class="spinContainer">
                    <p class="spinnerBtn" onclick="<?php echo $spinBtnFunction?>">
                        Spin
                    </p>
                    <div class="wheel">
                        <div class="number" style="--i:1;--clr:#FF8C00;"><span>0 <?php echo $currency?></span></div>
                        <div class="number" style="--i:2;--clr:#FF5733;"><span><?php echo intval($capital * 0.05);?> <?php echo $currency?></span></div>
                        <div class="number" style="--i:3;--clr:#3498DB;"><span><?php echo intval($level1Earning * 10);?> <?php echo $currency?></span></div>
                        <div class="number" style="--i:4;--clr:#9b7700;"><span><?php echo intval($level1Earning * 5);?> <?php echo $currency?></span></div>
                        <div class="number" style="--i:5;--clr:#C70039;"><span><?php echo intval($capital * 0.15);?> <?php echo $currency?></span></div>
                        <div class="number" style="--i:6;--clr:#2ECC71;"><span>FREE<br>SPIN</span></div>
                        <div class="number" style="--i:7;--clr:#34495E;"><span><?php echo intval($capital * 0.1);?> <?php echo $currency?></span></div>
                        <div class="number" style="--i:8;--clr:#74b300;"><span><?php echo $capital * 10;?> <?php echo $currency?></span></div>
                        <div class="number" style="--i:9;--clr:#16A085;"><span><?php echo intval($level1Earning * 0.5);?> <?php echo $currency?></span></div>
                    </div>
                </div>

                <div class="spinInfo">
                    <div class="spinMainDiv">
                        <h1>Spin Details:</h1>
                        <p>Available spin(s): <?php echo $current_spin_status?></p>
                        <p class="spinAction-progress">Click the SPIN button to start.</p>
                        <?php if ($current_spin_status === 0): ?>
                            <form action="" method="POST">
                                <?php if (!empty($error)): ?>
                                    <p class="spinError"><?php echo $error; ?></p>
                                <?php endif; ?>

                                <div class="sateArrange">
                                    <input type="text" name="stakeAmount" placeholder="Enter Amount to stake" required>
                                    <button type="submit" class="stake">STAKE</button>
                                </div>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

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
                        Discover unparalleled possibilities on our trading platform! Seamlessly designed for traders of all backgrounds, we offer a comprehensive suite of tools and resources to elevate your trading experience. Gain access to real-time market data, advanced analysis tools, and a vibrant community of fellow traders. Whether you're a novice seeking guidance or a seasoned professional looking for new opportunities, our platform is your gateway to success. Join us today and unlock your potential in the world of trading!
                      </p>
                    </div>
                </div>
                <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
            </footer>
        </main>
    </div>

    <!--Result Box-->
    <div class="resultBox">
        <div class="icon">
            <i class="fa-solid fa-<?php echo $iconClass?>"></i>
        </div>
        <div class="completeText"><?php echo $applauseMessage?></div>
        <div class="scoreText">
            <p>You <?php echo $resultMessage?> <span><?php echo $sanitizedCurrency?> <?php echo $prize?></span></p>
        </div>
        <div class="buttons">
            <a href="affiliateSpin&Win.php" class="preview">Spin&nbsp;again</a>
            <a href="affiliateSpin&Win.php" class="preview">Go&nbsp;back</a>
        </div>
    </div>
    <a href="affiliateSpin&Win.php" class="spinOverlay"></a>

    <!-- Custom JS -->
    <script>

        function spinTheWheel(rotateValue) {
            let wheel = document.querySelector('.wheel');
            let spinnerBtn = document.querySelector('.spinnerBtn');
            let resultDiv = document.querySelector('.resultBox');
            let spinOverlay = document.querySelector('.spinOverlay');
            let spinActionUpdate = document.querySelector('.spinAction-progress');
            spinActionUpdate.innerHTML = 'Spinning...';
            wheel.style.transform = "rotate(" + rotateValue + "deg)";
            setTimeout(() => {
                spinActionUpdate.innerHTML = 'Click the SPIN button to start.';
                resultDiv.style.display = 'flex';
                spinOverlay.style.display = 'block';
        fetch('affiliateSpin&Win.php', {  // URL to your PHP file
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'action=myFunction'
        })
        .then(response => response.text())
        .then(data => {
            console.log('Response from PHP:', data);
        })
        .catch(error => console.error('Error:', error));
            }, 10200);
        }

        function spinsStatusAlert() {
            alert('No spins available to play! Come back on another spinning day or you can get spins by staking your balance.');
        }

    </script>
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
</body>
</html>