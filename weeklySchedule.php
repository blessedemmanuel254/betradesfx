<?php
include 'adminDashConnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $column = $_POST['column'];
    $action = $_POST['action'];
    $newStatus = $action === 'Enable' ? 1 : 0;

    // Update database based on the action
    $stmt = $conn->prepare("UPDATE s_users SET $column = ?");
    $stmt->bind_param("i", $newStatus);
    $stmt->execute();
    $stmt->close();

    // Send response back
    echo json_encode(['status' => $newStatus, 'action' => $action]);
    exit;
}

// Fetch current statuses for all tasks
$statusQuery = $conn->query("SELECT trivia_status, ads_status, spin_status, youtube_status, memes_status, tiktok_status FROM s_users LIMIT 1");
$status = $statusQuery->fetch_assoc();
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
          <p class="affiliateName">Weekly Schedule</p>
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
                    <i class="fa-solid fa-chart-column"></i>
                    <p>Dashboard</p>
                  </div>
               </a>
              </li>
              <li class="active">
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
                    <i class="fa-solid fa-people-group"></i>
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
              <p class="dashTitle">Weekly Schedule</p>
          </div>
          <i class="fa-brands fa-weebly"></i>
        </div>
        <div class="tableContainer">
          <main class="table1 admin">
            <section class="tableHeader admin">
              <h2>Bemula / <span>Networking services</span></h2>
            </section>
            <section class="tableBody admin">
              <table>
                <thead>
                  <th>Id.</th>
                  <th>Day</th>
                  <th>Task</th>
                  <th>Toggle</th>
                </thead>
                <tbody>
                  <?php
                  $tasks = [
                      'trivia_status' => 'Trivia Questions',
                      'ads_status' => 'Click Ads',
                      'spin_status' => 'Spin & Win',
                      'youtube_status' => 'YouTube Videos',
                      'memes_status' => 'Post Memes',
                      'tiktok_status' => 'Tiktok Videos',
                  ];
                  $days = ['MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY'];

                  $i = 1;
                  foreach ($tasks as $column => $task) {
                    $currentStatus = $status[$column] ?? 0;
                    $action = $currentStatus == 1 ? 'Disable' : 'Enable';
                    $class = $currentStatus == 1 ? 'deactivate' : 'activate';

                    echo "
                      <tr>
                        <td>$i</td>
                        <td>{$days[$i - 1]}</td>
                        <td>$task</td>
                        <td><p class='status $class' data-column='$column'>$action</p></td>
                      </tr>";
                    $i++;
                  }
                  echo "
                    <tr>
                      <td>$i</td>
                      <td>SUNDAY</td>
                      <td>Normal Activities</td>
                      <td><p>No action</p></td>
                    </tr>
                  ";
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
                    Our platform empowers traders and affiliates alike with cutting-edge tools, seamless user experiences, and unparalleled earning potential. Together, we bridge the gap between innovation and financial growth, fostering a community where every new person strengthens our mission. Let's continue to lead the charge in transforming lives and unlocking financial freedom. Thank you for your invaluable contributions—your leadership is the cornerstone of our success!
                  </p>
                </div>
            </div>
            <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
        </footer>
    </main>
    </div>

    <script>
      $(document).on('click', '.status', function () {
        const column = $(this).data('column');
        const action = $(this).text();
        const confirmation = confirm(`Are you sure you want to ${action.toLowerCase()} this task?`);

        if (confirmation) {
            $.post('', { column, action }, function (response) {
                const data = JSON.parse(response);
                const newAction = data.status == 1 ? 'Disable' : 'Enable';
                const newClass = data.status == 1 ? 'deactivate' : 'activate';

                $(`[data-column="${column}"]`)
                    .text(newAction)
                    .removeClass('activate deactivate')
                    .addClass(newClass);
            });
        }
      });
    </script>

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