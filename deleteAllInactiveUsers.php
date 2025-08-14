<?php
include 'adminDashConnect.php';

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin users/affiliate~be.trades</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.4/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.4/js/dataTables.bootstrap4.min.js"></script>
    <link rel="website icon" type="png" href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/Dashboard.css">
    <link rel="stylesheet" href="styles/dashMain.css">
    <link rel="stylesheet" href="styles/yourEarnings.css">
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
              <li>
                <a href="admin.php">
                  <div class="sideIcon">
                    <i class="fa-solid fa-clapperboard"></i>
                    <p>Dashboard</p>
                  </div>
               </a>
              </li>
              <li>
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-people-group"></i>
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
                    <i class="fa-solid fa-graduation-cap"></i>
                    <p>Users</p>
                    <span class="arrow">▼</span>
                  </div>
                  
                  <ul class="answer">
                    <a href="adminSiteUsers.php"><li>Site&nbsp;Users</li></a>
                    <a href="adminAffiliateUsers.php"><li>Affiliate&nbsp;users</li></a>
                  </ul>
                </a>
              </li>
              <li class="active">
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-people-group"></i>
                    <p>Inactive&nbsp;Users</p>
                    <span class="arrow">▼</span>
                  </div>

                  <ul class="answer">
                    <a href="inactiveUsers.php"><li>View&nbsp;Inactives</li></a>
                    <a href="deleteAllInactiveUsers.php"><li class="current">Delete&nbsp;Inactives</li></a>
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
                    <a href="totalCompanyPayouts.php"><li> Total&nbsp;Payouts</li></a>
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
                    <i class="fa-regular fa-address-book"></i>
                    <p>Transactions</p>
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
      
      <div class="overlay" onclick="togglePopupConfirmationSlide()" id="overlayPopUp"></div>
      <!-- Main -->
      <main class="main-container">
        <div class="deleteInactivesMainDiv">
          <div id="popUpDiv" class="popUpDiv">
            <p>Delete all inactive affiliate users!</p>
            <div class="innerPopLower">
              <p onclick="togglePopupConfirmationSlide()">Cancel</p>
              <a class="ok-btn" href="">Ok</a>
            </div>
          </div>
          <div>
            <h1>Delete All Inactive Affiliate Users:</h1>
            <p class="deleteDescP">Get rid of all Inactive Affiliate Users in the database!</p>
          </div>

          <p class="totalInactivesP">Total Inactive Affiliate user(s) : <span>171</span></p>

          <form>
            <div class="ceopass-box">
              <input autocomplete="off" id="password2" type="password" namel="ceo_pass" required>
              <span>Enter CEO password</span>
              <i id="eye-icon2" class="toggle-password fas fa-eye" onclick="togglePasswordVisibility2()"></i>
            </div>

            <input class="submit-btn" onclick="togglePopupConfirmationSlide()" type="submit" value="Confirm&nbsp;Delete">
          </form>
        </div>

        <!--footer section-->
        <footer class="admin">
          <p>Copyright &copy; 2024 <span>Be.Trades </span>&#8226; All rights reserved. Site built by <a href="https://www.instagram.com/blessedemmanuel254">Emmanuel's Developers</a>.</p>
        </footer>
      </main>
      <script src="scripts/Dashboard.js"></script>
      <script src="scripts/styles.js"></script>
  </body>
</html> 