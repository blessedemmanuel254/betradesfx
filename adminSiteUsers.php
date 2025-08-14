<?php 
include 'adminDashConnect.php';

// Fetch all users from the database
$query = "SELECT * FROM users";
$result = $conn->query($query);

// Function to mask the email address
function maskEmail($email) {
  $parts = explode('@', $email);
  $namePart = $parts[0];
  $nameLength = strlen($namePart);

  // Mask only if the length is greater than 2; otherwise, return the original part.
  if ($nameLength > 2) {
      $maskedNamePart = substr($namePart, 0, 2) . str_repeat('*', $nameLength - 2);
  } else {
      $maskedNamePart = $namePart;
  }
  
  return $maskedNamePart . '@' . $parts[1];
}

// Function to delete a user
function deleteUser($userId) {
    global $conn;
    $deleteQuery = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();
    header("Location: adminSiteUsers.php"); // Refresh the page after deletion
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['deleteUserId'])) {
    deleteUser($_POST['deleteUserId']);
}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin users/site~be.trades</title>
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
          <p class="affiliateName">Site Users</p>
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
              <li class="active">
                <a class="question" onclick="toggleAnswer(this)" href="#">
                  <div class="sideIcon">
                    <i class="fa-solid fa-globe"></i>
                    <p>Users</p>
                    <span class="arrow">▼</span>
                  </div>
                  
                  <ul class="answer">
                    <a href="adminSiteUsers.php"><li class="current">Site&nbsp;Users</li></a>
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
          <div class="tableContainer">
            <div class="adminUserAddDiv">
              <a class="newUserAddBtn" href="newUser.php">Add new user</a>
            </div>
            <main class="table1 admin">
              <section class="tableHeader admin">
                <h2>Total site users / <span>betrades community</span></h2>
              </section>
              <section class="tableBody admin">
                <table>
                  <thead>
                    <tr>
                      <th> Id. </th>
                      <th> First Name </th>
                      <th> Last Name </th>
                      <th> Country </th>
                      <th> Email </th>
                      <th> Date </th>
                      <th> Update </th>
                      <th> Delete </th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php 
                      $counter = 1;
                      if ($result->num_rows > 0) {
                          while ($row = $result->fetch_assoc()) {
                              $maskedEmail = maskEmail($row['email']);
                              echo "<tr>
                                  <td>{$counter}.</td>
                                  <td>{$row['firstName']}</td>
                                  <td>{$row['lastName']}</td>
                                  <td>{$row['countrySelect']}</td>
                                  <td>{$maskedEmail}</td>
                                  <td>{$row['registrationdate']}</td>
                                  <td><a href='adminUpdateSiteUser.php?updateid=" . htmlspecialchars($row['id']) . "'><p class='update_btn'>Update</p></a></td>

                                  <td>
                                      <form method='POST' onsubmit='return confirmDelete();'>
                                          <input type='hidden' name='deleteUserId' value='{$row['id']}'>
                                          <button type='submit' class='delete_btn'>Delete</button>
                                      </form>
                                  </td>
                              </tr>";
                              $counter++;
                          }
                      } else {
                          echo "<tr><td colspan='8'>No users found.</td></tr>";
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
              <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
          </footer>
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