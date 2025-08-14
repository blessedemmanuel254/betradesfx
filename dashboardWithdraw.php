<?php
include 'affiliateDashConnect.php';

$error = ""; // To store error messages
$successMessage = ""; // To store success messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = number_format($_POST['amount']);
    $wallet = htmlspecialchars(trim($_POST['wallet']));
    $transactionFee = number_format($level2Earning);

    // Validation
    if (empty($amount) || empty($wallet)) {
        $error = "Please fill all fields!";
    } elseif ($amount < $minimumwithdrawBalance) {
        $error = "Request not successfull! Minimum withdrawal amount is $currency $minimumwithdrawBalance";
    } elseif ($amount > $currentBalance) {
        $error = "You do not have sufficient funds in your account to withdraw $currency $amount";
    } else {
        // Calculate the net withdrawal amount after the fee
        $disbursedAmount = $amount - $transactionFee;

        // Calculate the new balance after withdrawal
        $balanceAfter = $currentBalance - $amount;

        // Generate unique transaction reference
        $transactionReference = "SRV" . strtoupper(uniqid());

        // Prepare and execute the withdrawal insertion
        $withdrawStmt = $conn->prepare("
          INSERT INTO withdrawal (
            user_id, 
            amount_before_deduction,
            amount_after_deduction,
            account_currency,
            wallet, 
            status,
            transaction_reference
          ) VALUES (?, ?, ?, ?, ?, 'Pending', ?)
      ");
      $withdrawStmt->bind_param("iddsss", $affiliate_user_id, $amount, $disbursedAmount, $currency, $wallet, $transactionReference);


        if ($withdrawStmt->execute()) {
            $currentBalance = $balanceAfter;
            $successMessage = "Withdrawal request of $currency $amount has been submitted successfully!  
            $currency $disbursedAmount will be timely disbursed to your wallet.";
        } else {
            $error = "An error occurred while processing your request. Please try again later.";
        }

        $withdrawStmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard ~ be.trades</title>
    <link rel="website icon" type="png"
    href="images/betradeslogo.jpg">

    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/Dashboard.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
  </head>
  <body>
    <div class="loader"></div>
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
                            <a class="question" onclick="toggleAnswer(this)" href="#">
                                <div class="sideIcon">
                                    <i class="fa-regular fa-face-smile"></i>
                                    <p>Withdrawal</p>
                                    <span class="arrow">▼</span>
                                </div>
                                <ul class="answer">
                                    <a href="dashboardWithdraw.php"><li class="current">Withdraw</li></a>
                                    <a href="withdrawalHistory.php"><li>Withdraw&nbsp;History</li></a>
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
        <div class="allDashmainDiv">
          <div class="dashHeader">
            <div class="dashHD">
              <p class="topHeader">Affiliate</p>
              <p class="dashTitle">Withdraw</p>
            </div>
            <i class="fa-solid fa-people-group"></i>
          </div>
          <form class="dashWithdrawalDiv" method="POST" action="dashboardWithdraw.php">
            <h1><span>Withdraw /</span> Bemula Earnings</h1>
            <?php if (!empty($successMessage)): ?>
              <div class="notifierDiv success">
                <div class="topNotifySection">
                  <i class="fa-solid fa-circle-check"></i>
                  <div>
                    <p>Success</p>
                    <i class="fa-solid fa-xmark"></i>
                  </div>
                </div>
                <p><?php echo $successMessage; ?></p>
              </div>
            <?php elseif (!empty($error)): ?>
              <div class="notifierDiv action">
                <div class="topNotifySection">
                  <i class="fa-solid fa-triangle-exclamation"></i>
                  <div>
                    <p>Error</p>
                    <i class="fa-solid fa-xmark"></i>
                  </div>
                </div>
                <p><?php echo $error; ?></p>
              </div>
            <?php endif; ?> 
            <div class="notifierDiv">
              <div class="topNotifySection">
                <i class="fa-regular fa-calendar-check"></i>
                <div>
                  <p>Important</p>
                  <i class="fa-solid fa-xmark"></i>
                </div>
              </div>
              <p>The phone number associated with your withdrawal request is <?php echo htmlspecialchars($phone);?>. If this is not the number to be used, click on <a href="">Verify Me</a> to continue to the authentication process.</p>
            </div>
            <div class="withdrawLower">
              <div class="card">
                  <div class="affidesc">
                    <h3>CURRENT BALANCE</h3>
                    <div class="currenyAndAmount">
                      <p class="currency">USD</p>
                      <h2><?php echo $currency;?> <?php echo number_format($currentBalance, 2); ?></h2>
                    </div>
                    <p class="percentageChange">+14.9% increase</p>
                    <p>Withdrawable balance</p>
                  </div>
                  <i class="fa-solid fa-money-check-dollar fa-2x"></i>
              </div>
              <div class="inputsDiv">
                <span>Amount:</span>
                <input type="number" placeholder="Enter amount" name="amount" value="<?php echo htmlspecialchars($amount ?? ''); ?>" required></input>
                <span>Select payment method:</span>
                <select id="withdrawwallet" name="wallet" required>
                    <option value="" disabled selected>--Select wallet--</option>
                    <option value="M-PESA">M-PESA</option>
                    <option value="AIRTEL MONEY">AIRTEL MONEY</option>
                    <option value="TIGO">TIGO</option>
                    <option value="MTN">MTN</option>
                    <option value="BANK TRANSFER">BANK TRANSFER</option>
                    <option value="CREDIT CARD">CREDIT CARD</option>
                    <option value="DEBIT CARD">DEBIT CARD</option>
                </select>
                <button type="submit">Request Withdrawal</button>
              </div>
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
                      Discover unparalleled possibilities on our trading platform! Seamlessly designed for traders of all backgrounds, we offer a comprehensive suite of tools and resources to elevate your trading experience. Gain access to real-time market data, advanced analysis tools, and a vibrant community of fellow traders. Whether you're a novice seeking guidance or a seasoned professional looking for new opportunities, our platform is your gateway to success. Join us today and unlock your potential in the world of trading!
                    </p>
                  </div>
              </div>
              <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
          </footer>
        </div>
      </main>

    </div>

    <!-- Custom JS -->
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
  </body>
</html>