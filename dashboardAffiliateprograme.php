<?php
include 'affiliateDashConnect.php';

$affiliate_user_id = $_SESSION['affiliate_user_id'];
$bonus = $level1Earning;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    
    <title>Home~be.trades</title>
    <link rel="website icon" type="png" 
    href="images/betradeslogo.jpg">

    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/Dashboard.css">
    <link rel="stylesheet" href="styles/dashMain.css">
    <link rel="stylesheet" href="styles/footer.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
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
              <span class="affiliateName">PIPS<span>FLOW</span></span>
            </div>
            <div class="inHeaderContainer">
                <img src="images/Tanzania flag.png" alt="Kenya Flag" class="headerCFlag">
                <div class="header-right">
                  EW<?php echo $affUsername[0]; echo $affUsername[0]; ?>
                </div>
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
                                    <a href="dashboardFreeCourse.php"><li>Get&nbsp;Started</li></a>
                                    <a href="dashboardMentorship.php"><li>Course</li></a>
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
                        <li class="active">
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
                    <p class="topHeader">Pipsflow</p>
                    <p class="dashTitle">Affiliates</p>
                </div>
                <i class="fa-regular fa-circle-user"></i>
            </div>

            <h1> Welcome Back: <span><?php echo htmlspecialchars($affUsername); ?></span></h1>
            <div class="affiliate-layout intro">
                <div> 
                    <p>Referral&nbsp;Code&nbsp;:</p>
                    <p id="referral_code" class="referral_code" onclick="copyReferralCode()">74JHDFS84<?php echo htmlspecialchars($my_referral_code); ?></p>
                    <p id="codeButton-copy" onclick="copyReferralCode()" class="copy-btn">Copy&nbsp;Code</p>
                </div>
                <div>
                    <div>
                        <div class="i-info"><i class="fa-solid fa-arrow-down"></i>
                            <p>Venture&nbsp;:</p>
                        </div>
                        <p class="percentage">100% Expenses</p>
                    </div>
                    <p class="money investment">USD 10<?php echo $currency;?> <?php echo number_format($capital, 2); ?></p>
                </div>
                <div>
                    <div>
                        <div class="i-info"><i class="fa-solid fa-arrow-up"></i>
                            <p>Total Profit&nbsp;:</p>
                        </div>
                        <p class="percentage nth"><?php echo number_format($percentage_profit, 2);?>% profits</p> 
                    </div>
                    <p class="money">USD 237<?php echo $currency;?> <?php echo number_format($totalProfits, 2); ?></p>
                </div>

            </div>
            <div class="affiliate-layout">
                <div class="card">
                    <div class="affidesc">
                        <h3>Balance</h3>
                        <div class="currenyAndAmount">
                          <p class="currency">USD</p>
                          <h2>245<?php echo $currency;?> <?php echo number_format($currentBalance, 2); ?></h2>
                        </div>
                        <p class="percentageChange">+14.9% increase</p>
                        <p>Available balance</p>
                    </div>
                    <i class="fa-solid fa-money-check-dollar fa-2x"></i>
                </div>

                <div class="card">
                    <div class="affidesc">
                        <h3>Withdrawn</h3>
                        <div class="currenyAndAmount">
                          <p class="currency">USD</p>
                          <h2><?php echo $currency;?> <?php echo number_format($total_withdrawn, 2); ?></h2>
                        </div>
                        <p class="percentageChange">+1.7% increase</p>
                        <p>Money out</p>
                    </div>
                    <i class="fa-regular fa-money-bill-1 fa-2x"></i>
                </div>

                <div class="card">
                    <div class="affidesc">
                        <h3>Processing</h3>
                        <div class="currenyAndAmount">
                          <p class="currency">USD</p>
                          <h2><?php echo $currency;?> <?php echo number_format($total_pending, 2); ?></h2>
                        </div>
                        <p class="percentageChange">0%</p>
                        <p>Pending request...</p>
                    </div>
                    <i class="fa-solid fa-recycle fa-2x"></i>
                </div>

                <div class="card">
                    <div class="affidesc">
                        <h3>Trivia Balance</h3>
                        <div class="currenyAndAmount">
                          <p class="currency">USD</p>
                          <h2><?php echo $currency;?> <?php echo number_format($triviaBalance, 2); ?></h2>
                        </div>
                        <p class="percentageChange">+1.1% increase</p>
                        <p>Answer and earn</p>
                    </div>
                    <i class="fa-solid fa-microphone-lines"></i>
                </div>
                <div class="card">
                    <div class="affidesc">
                        <h3>Direct&nbsp;Referrals</h3>
                        <div class="currenyAndAmount">
                          <p class="currency">USD</p>
                          <h2><?php echo $level1Count; ?></h2>
                        </div>
                        <p class="percentageChange">+2.5% increase</p>
                        <p>Your team</p>
                    </div>
                    <i class="fa-solid fa-people-group fa-2x"></i>
                </div>

                <div class="card">
                    <div class="affidesc">
                        <h3>Welcome Bonus</h3>
                        <div class="currenyAndAmount">
                          <p class="currency">USD</p>
                          <h2><?php echo $currency;?> <?php echo number_format($bonus, 2); ?></h2>
                        </div>
                        <p class="percentageChange">+100%</p>
                        <p>Welcome bonus</p>
                    </div>
                    <i class="fa-solid fa-gift fa-2x"></i>
                </div>
            </div>
            <div class="loweraffiliate">
                <h4>Your&nbsp;Referral&nbsp;Link:</h4>
                <p class="loweraffiliateLink"><?php echo htmlspecialchars($referral_link); ?></p>
                <div class="linkbtn">
                    <button id="linkbtn" class="copy-btn" onclick="copyReferralLink()">Copy&nbsp;Link</button>
                    <a href="https://chat.whatsapp.com/DtxUfR63Z0q3hjYmhsVa5T" class="sharebtn">Join&nbsp;Telegram Channel</a>
                </div>
                <?php
                if ($currentBalance >= $minimumwithdrawBalance) {
                    echo '
                        <h3>
                            Hooray🥳! You have reached the minimum withdrawal amount! You can now proceed with your withdrawal. Simply click on the <span>Take Profit</span> button below to access your funds. Thank you for choosing our services!.
                        </h3>
                        <a class="withDrawButton" href="dashboardWithdraw.php">Take Profit</a>
                    ';
                }
                ?>


                <!--footer section-->
                <footer>
                    <div class="platform">
                        <div class="platform-ih">
                            <img src="images/betradeslogo.jpg" alt="Betrades Logo">
                            <h1>BE<br>TRADES</h1>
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
    <script>
        function copyReferralLink() {
        const referralText = "<?php echo $referral_link; ?>";
        navigator.clipboard.writeText(referralText).then(() => {
            alert('Bemula referral link copied to clipboard!');
        });
        }
        function copyReferralCode() {
        const referralText = "<?php echo $my_referral_code; ?>";
        navigator.clipboard.writeText(referralText).then(() => {
            alert('Referral code copied to clipboard!');
        });
        }
    </script> 
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
</body>
</html>