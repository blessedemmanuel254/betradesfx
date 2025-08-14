<?php
include 'adminDashConnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'];
  $withdrawal_id = $_POST['withdrawal_id'];

  // Check the current status of the withdrawal
  $statusQuery = "SELECT status FROM withdrawal WHERE withdrawal_id = ?";
  $stmt = $conn->prepare($statusQuery);
  $stmt->bind_param('i', $withdrawal_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $currentStatus = strtolower($row['status']);

      // Prevent duplicate actions
      if (($action === 'approve' && $currentStatus === 'approved') || 
          ($action === 'reject' && $currentStatus === 'rejected')) {
          echo json_encode(['success' => false, 'message' => 'Action already performed.']);
          exit;
      }

      // Define the update query based on the action
      if ($action === 'approve') {
          $query = "UPDATE withdrawal SET status = 'Approved', processed_date = NOW() WHERE withdrawal_id = ?";
      } elseif ($action === 'reject') {
          $query = "UPDATE withdrawal SET status = 'Rejected', processed_date = NULL WHERE withdrawal_id = ?";
      }

      if (isset($query)) {
          $stmt = $conn->prepare($query);
          $stmt->bind_param('i', $withdrawal_id);
          if ($stmt->execute()) {
              echo json_encode(['success' => true, 'message' => ucfirst($action) . 'd successfully.']);
          } else {
              echo json_encode(['success' => false, 'message' => 'Failed to ' . $action . '.']);
          }
      }
  } else {
      echo json_encode(['success' => false, 'message' => 'Withdrawal record not found.']);
  }
  exit;
}

$query = "SELECT * FROM withdrawal";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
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
              <li class="active">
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
              <p class="dashTitle">Withdrawals</p>
          </div>
          <i class="fa-solid fa-comment-dollar"></i>
        </div>
        <div class="tableContainer">
          <main class="table1 admin">
            <section class="tableHeader admin">
              <h2>Bemula / <span>User Withdrawals</span></h2>
            </section>
            <section class="tableBody admin">
              <table>
                <thead>
                  <th>Id.</th>
                  <th>Reference No.</th>
                  <th>User Id.</th>
                  <th>Status</th>
                  <th>Amount</th>
                  <th>Currency</th>
                  <th>Wallet</th>
                  <th>Action</th>
                  <th>Requested On:</th>
                  <th>Approved On:</th>
                </thead>
                <tbody>
                  <?php
                    $frontend_id = 0;
                    if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      $frontend_id++;
                      $processedDate = empty($row['processed_date']) ? '------' : $row['processed_date'];
                      $statusClass = strtolower($row['status']); // Convert status to lowercase for class
                      $statusClass = $statusClass === 'pending' ? 'deactivate' :
                                    ($statusClass === 'approved' ? 'activate' :
                                    ($statusClass === 'rejected' ? 'rejected' : ''));

                      echo "<tr>
                        <td>$frontend_id</td>
                        <td>{$row['transaction_reference']}</td>
                        <td>{$row['user_id']}</td>
                        <td><p class='status $statusClass'>{$row['status']}</p></td>
                        <td>{$row['amount_after_deduction']}</td>
                        <td>'{$row['account_currency']}'</td>
                        <td>{$row['wallet']}</td>
                        <td>
                          <div class='actionsCombined'>
                            <p class='status activate approve-btn' data-id='{$row['withdrawal_id']}'>Approve</p>
                            <p class='status delete_btn reject-btn' data-id='{$row['withdrawal_id']}'>Reject</p>
                          </div>
                        </td>
                        <td>{$row['requested_date']}</td>
                        <td>$processedDate</td>
                      </tr>";
                    }
                  } else {
                    echo "<tr><td colspan='10' style='text-align:center;'>No withdrawal records found</td></tr>";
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
                    Our platform empowers traders and affiliates alike with cutting-edge tools, seamless user experiences, and unparalleled earning potential. Together, we bridge the gap between innovation and financial growth, fostering a community where every new person strengthens our mission. Let's continue to lead the charge in transforming lives and unlocking financial freedom. Thank you for your invaluable contributions—your leadership is the cornerstone of our success!
                  </p>
                </div>
            </div>
            <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
        </footer>
    </main>
    </div>

    <!-- Custom JS -->
    <script>
    $(document).ready(function () {
        function performAction(action, withdrawalId) {
            if (confirm(`Are you sure you want to ${action} this withdrawal?`)) {
                $.ajax({
                    url: '',
                    type: 'POST',
                    data: {action: action, withdrawal_id: withdrawalId},
                    success: function (response) {
                        let res = JSON.parse(response);
                        alert(res.message);
                        if (res.success) {
                            location.reload();
                        }
                    },
                    error: function () {
                        alert('An error occurred. Please try again.');
                    }
                });
            }
        }

        $('.approve-btn').click(function () {
            let withdrawalId = $(this).data('id');
            performAction('approve', withdrawalId);
        });

        $('.reject-btn').click(function () {
            let withdrawalId = $(this).data('id');
            performAction('reject', withdrawalId);
        });
    });
    </script>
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