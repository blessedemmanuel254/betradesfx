<?php 
include 'adminDashConnect.php';

// Fetch Total Users
$stmt = $conn->prepare("SELECT COUNT(*) FROM users");
$stmt->execute();
$stmt->bind_result($totalUsers);
$stmt->fetch();
$stmt->close();

// Fetch Affiliates
$stmt = $conn->prepare("SELECT COUNT(*) FROM s_users");
$stmt->execute();
$stmt->bind_result($totalAffiliates);
$stmt->fetch();
$stmt->close();

// Fetch Active Affiliates
$stmt = $conn->prepare("SELECT COUNT(*) FROM s_users WHERE activation_status = 1");
$stmt->execute();
$stmt->bind_result($activeAffiliates);
$stmt->fetch();
$stmt->close();

// Fetch Inactive Affiliates
$stmt = $conn->prepare("SELECT COUNT(*) FROM s_users WHERE activation_status = 0");
$stmt->execute();
$stmt->bind_result($inactiveAffiliates);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin Dashboard~be.trades</title>
    <link rel="website icon" type="png" href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/Dashboard.css">
    <link rel="stylesheet" href="styles/dashMain.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
  </head>
  <body>
    <div class="loader"></div>
    <div id="popupMessage" class="popupMessage"><i class="fa-solid fa-circle-check"></i><p>Email submitted successfully!</p></div>
    <div id="duplicatePopupMessage" class="popupMessage duplicate"><i class="fa-solid fa-triangle-exclamation"></i><p>This email is already subscribed!</p></div>
    <div class="grid-container admin">
      <!-- Header -->
      <header class="header admin">
        <div class="menu-icon" onclick="toggleDashboardSmartSidebar()">
          <span class="material-icons-outlined">menu</span>
        </div>
        <div class="header-left admin">
          <p class="affiliateName">ADMIN DASHBOARD</p>
        </div>
        <div class="header-right">
          <?php echo $admin_firstName[0]; ?>
        </div>
      </header>
      <!-- End Header -->

      <!-- Sidebar -->
      <aside id="sidebar" class="admin_Sidebar">
        <div class="sidebar-title">
          <div class="sidebar-brand">
            <div class="company-logo">
              <img src="images/betradeslogo.jpg">
            </div>
            <div class="company-name">
              <p>ADMIN<br>DASHBOARD</p>
            </div>
          </div>
          <span class="material-icons-outlined" onclick="toggleDashboardSmartSidebar()">close</span>
        </div>

        <ul class="sidebar-list">
          <div class="ulContainer">
            <div class="ulMainlists">
              <li class="active">
                <a href="admin.php">
                  <div class="sideIcon">
                    <i class="fa-solid fa-chart-column"></i>
                    <p>Dashboard</p>
                  </div>
               </a>
              </li>
              <li>
                <a href="weeklySchedule.php">
                  <div class="sideIcon">
                    <i class="fa-brands fa-weebly"></i>
                    <p>Weekly&nbsp;Schedule</p>
                  </div>
                </a>
              </li>
              <li>
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-print"></i>
                    <p>Admin&nbsp;Profits</p>
                    <span class="arrow">▼</span>
                  </div>

                  <ul class="answer">
                    <a href="adminProfits.php"><li>View&nbsp;Profits</li></a>
                    <a href="withdrawAdminProfits.php"><li>Withdraw&nbsp;Profits</li></a>
                  </ul>
                </a>
              </li>
              <li>
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-globe"></i>
                    <p>Users</p>
                    <span class="arrow">▼</span>
                  </div>
                  
                  <ul class="answer">
                    <a href="adminSiteUsers.php"><li>Site&nbsp;Users</li></a>
                    <a href="adminAffiliateUsers.php"><li>Affiliate&nbsp;users</li></a>
                  </ul>
                </a>
              </li>
              <li>
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>Inactive&nbsp;Users</p>
                    <span class="arrow">▼</span>
                  </div>

                  <ul class="answer">
                    <a href="inactiveUsers.php"><li>View&nbsp;Inactives</li></a>
                    <a href="deleteAllInactiveUsers.php"><li>Delete&nbsp;Inactives</li></a>
                  </ul>
                </a>
              </li>
              <li>
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-circle-plus"></i>
                    <p>Payouts</p>
                    <span class="arrow">▼</span>
                  </div>

                  <ul class="answer">
                    <a href="recentPayouts.php"><li>Recent&nbsp;Payouts</li></a>
                    <a href="pendingPayouts.php"><li> Pending&nbsp;Payouts</li></a>
                    <a href="totalCompanyPayouts.php"><li>Total&nbsp;Payouts</li></a>
                  </ul>
                </a>
              </li>
              <li>
                <a href="joinedToday.php">
                  <div class="sideIcon">
                    <i class="fa-solid fa-hand"></i>
                    <p>Joined&nbsp;Today</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="transactionsHistory.php">
                  <div class="sideIcon">
                    <i class="fa-solid fa-comment-dollar"></i>
                    <p>Withdrawals</p>
                  </div>
                </a>
              </li>
              <li>
                <a href="socialHandles.php">
                  <div class="sideIcon">
                    <i class="fa-solid fa-hand"></i>
                    <p>Social&nbsp;handles</p>
                  </div>
                </a>
              </li>
            </div>
            <li>
              <a href="adminLogout.php">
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
              <p class="topHeader">Admin</p>
              <p class="dashTitle">Dashboard</p>
          </div>
          <i class="fa-solid fa-chart-column"></i>
        </div>
        <div class="accounth3AndDetails admin">
          <h3 class="admin">Welcome Admin <span><?php echo $admin_firstName;?></span>, <br> Stay on top of everything and continue making a positive impact on our forex trading community.</h3>
        </div>
        <div class="affiliate-layout">
            <div class="card-admin">
                <div class="affidesc">
                    <h3>TOTAL&nbsp;USERS</h3>
                    <p>Your community</p>
                    <h2><?php echo $totalUsers; ?></h2>
                </div>
                <i class="fa-solid fa-globe"></i>
            </div>

            <div class="card-admin">
                <div class="affidesc">
                  <h3>AFFILIATES</h3>
                  <p>Networking</p>
                  <h2><?php echo $totalAffiliates; ?></h2>
                </div>
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="card-admin">
              <div class="affidesc">
                <h3>ACTIVE&nbsp;AFFILIATES</h3>
                <p>BeMULA Gang</p>
                <h2><?php echo $activeAffiliates; ?></h2>
              </div>
              <i class="fa-solid fa-tower-broadcast"></i>
            </div>

            <div class="card-admin">
                <div class="affidesc">
                  <h3>INACTIVE&nbsp;AFFILIATES</h3>
                  <p>Silent network</p>
                  <h2><?php echo $inactiveAffiliates; ?></h2>
                </div>
                <i class="fa-solid fa-microphone-lines-slash"></i>
            </div>

            <div class="card-admin">
                <div class="affidesc">
                  <h3>JOINED&nbsp;TODAY&nbsp;(SITE)</h3>
                  <p>Site&nbsp;users</p>
                  <h2><?php echo $inactiveAffiliates; ?></h2>
                </div>
                <i class="fa-solid fa-microphone-lines-slash"></i>
            </div>
            
            <div class="card-admin">
                <div class="affidesc">
                  <h3>JOINED&nbsp;TODAY&nbsp;(AFFILIATE)</h3>
                  <p>Affiliate&nbsp;users</p>
                  <h2><?php echo $inactiveAffiliates; ?></h2>
                </div>
                <i class="fa-solid fa-microphone-lines-slash"></i>
            </div>
            
            <div class="card-admin">
              <div class="affidesc">
                <h3>COMPANY PROFITS</h3>
                <p>Total profits</p>
                <h2></h2>
              </div>
              <i class="fa-solid fa-sack-dollar"></i>
            </div>

            <div class="card-admin">
                <div class="affidesc">
                    <h3>TOTAL TRANSACTIONS</h3>
                    <p>Transactions' records</p>
                    <h2>0 USD</h2>
                </div>
                <i class="fa-solid fa-chart-line"></i>
            </div>

            <div class="card-admin">
                <div class="affidesc">
                    <h3>AFFILIATE</h3>
                    <p>Total transactions</p>
                    <h2>0 USD</h2>
                </div>
                <i class="fa-solid fa-signal"></i>
            </div>

            <div class="card-admin">
                <div class="affidesc">
                    <h3>MENTORSHIP</h3>
                    <p>Total transactions</p>
                    <h2>0 USD</h2>
                </div>
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>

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

    <!-- Custom JS -->
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
  </body>
</html>
