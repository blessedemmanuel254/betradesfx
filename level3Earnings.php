<?php
include 'affiliateDashConnect.php';

// Level 1 Earnings
$stmt = $conn->prepare("SELECT * FROM s_users WHERE referrer_id IN (SELECT user_id FROM s_users WHERE referrer_id IN (SELECT user_id FROM s_users WHERE referrer_id = ?))");
$stmt->bind_param('i', $affiliate_user_id);
$stmt->execute();
$result = $stmt->get_result();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Bemula Earnings Levels~betrades</title>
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
    <link rel="stylesheet" href="styles/yourEarnings.css">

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
                      <li class="active">
                          <a class="question" onclick="toggleAnswer(this)" href="#">
                              <div class="sideIcon">
                                  <i class="fa-solid fa-user-astronaut"></i>
                                  <p>Your&nbsp;Team</p>
                                  <span class="arrow">▼</span>
                              </div>
                              <ul class="answer">
                                  <a href="level1Earnings.php"><li>Level&nbsp;1</li></a>
                                  <a href="level2Earnings.php"><li>Level&nbsp;2</li></a>
                                  <a href="level3Earnings.php"><li class="current">Level&nbsp;3</li></a>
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
        <div class="allDashmainDiv">
          <div class="dashHeader">
            <div class="dashHD">
              <p class="topHeader">Bemula</p>
              <p class="dashTitle">Level&nbsp;3&nbsp;Earnings</p>
            </div>
            <i class="fa-solid fa-user-astronaut"></i>
          </div>

          <!-- Level 1 Table -->
          <div class="tableContainer">
            <main class="table1">
              <section class="tableHeader level2">
                <h1 class="main--title">Downlines / Level 3</h1>
              </section>
              <section class="tableBody">
                <table>
                  <thead>
                    <tr>
                      <th> Id. </th>
                      <th> Name </th> 
                      <th> Status </th>
                      <th> Date Joined</th>
                      <th> Phone </th>
                      <th> Earning </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $frontEndId = 1;
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                        $statusClass = $row['activation_status'] == 1 ? 'active' : 'inactive';
                        $statusText = $row['activation_status'] == 1 ? 'Active' : 'Inactive';
                        $earning = $row['activation_status'] == 1 ? number_format($level3Earning, 2) : number_format(0.00,2);
                        $totalLevel3Earning = number_format($level3Earnings, 2);
                        echo "
                        <tr>
                          <td>{$frontEndId}</td>
                          <td>{$row['username']}</td>
                          <td><p class='status {$statusClass}'>{$statusText}</p></td>
                          <td>{$row['registration_date']}</td>
                          <td>{$row['phone']}</td>
                          <td>$currency $earning</td>
                        </tr>
                        ";
                        $frontEndId++;
                      }
                      echo "<tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td style='background: #898888;'><strong>Total: $currency $totalLevel3Earning</strong></td>
                            </tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </section>
            </main>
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
              <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span>&#8226;<br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
          </footer>
        </div>
      </main>
    </div>

    <!-- Custom JS -->
    <script type="text/Javascript">
      $(document).ready(function() {
        $('table').DataTable({
          "footerCallback": function (row, data, start, end, display) {
              // Custom callback function if you need to calculate totals dynamically
          },
          "ordering": false // Disable ordering if you don't need it for this table
        });
      });

    </script>
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
  </body>
</html>