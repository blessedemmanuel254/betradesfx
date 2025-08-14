<?php
include 'adminDashConnect.php';

// Fetch all users from the database
$query = "SELECT * FROM s_users";
$result = $conn->query($query);

// Function to delete a user
function deleteUser($userId) {
  global $conn;
  $deleteQuery = "DELETE FROM s_users WHERE user_id = ?";
  $stmt = $conn->prepare($deleteQuery);
  $stmt->bind_param("i", $userId);
  $stmt->execute();
  $stmt->close();
  header("Location: adminAffiliateUsers.php"); // Refresh the page after deletion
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
          <p class="affiliateName">Affiliate Users</p>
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
                    <a href="adminSiteUsers.php"><li>Site&nbsp;Users</li></a>
                    <a href="adminAffiliateUsers.php"><li class="current" >Affiliate&nbsp;users</li></a>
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
              <p class="dashTitle">Affiliate Users</p>
            </div>
            <i class="fa-solid fa-user-doctor"></i>
          </div>
          <div class="tableContainer">
            <div class="adminUserAddDiv">
              <a class="newUserAddBtn" href="newAffiliateUser.php">Add new affiliate user</a>
            </div>
            <main class="table1 admin">
              <section class="tableHeader admin">
                <h2>Total affiliate users / <span>bemula networkers</span></h2>
              </section>
              <section class="tableBody admin">
                <table>
                  <thead>
                    <tr>
                      <th> Id. </th>
                      <th> Username&nbsp;(Upline_id)</th>
                      <th> Status </th>
                      <th> Additionals </th>
                      <th> Spin Balance </th>
                      <th> Country </th>
                      <th> Phone </th>
                      <th> Email </th>
                      <th> Date&nbsp;joined</th>
                      <th> Action </th>
                      <th> Update </th>
                      <th> Delete </th>
                    </tr>
                  </thead>
                    <?php 
                    $counter = 1;
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $email = base64_decode($row['email']);
                            $maskedEmail = substr(htmlspecialchars($email), 0, 2) . '***@' . explode('@', htmlspecialchars($email))[1];
                            $statusClass = $row['activation_status'] == 1 ? 'active' : 'inactive';
                            $statusText = $row['activation_status'] == 1 ? 'Active' : 'Inactive';
                            $actionText = $row['activation_status'] == 1 ? 'Deactivate' : 'Activate';
                            $actionClass = $row['activation_status'] == 1 ? 'deactivate' : 'activate';
                            
                            echo "<tr>
                                <td>{$counter}</td>
                                <td>{$row['username']}&nbsp;({$row['referrer_id']})</td>
                                <td><p class='status {$statusClass}'>{$statusText}</p></td>
                                <td>{$row['additionals_balance']}</td>
                                <td>{$row['spin_balance']}</td>
                                <td>{$row['country']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$maskedEmail}</td>
                                <td>{$row['registration_date']}</td>
                                <td><p class='status {$actionClass}' onclick='activate({$row['user_id']}, this)'>{$actionText}</p></td>
                                <td><a href='adminAffiliateUpdate.php?updateid=" . htmlspecialchars($row['user_id']) . "'><p class='update_btn'>Update</p></a></td>
                                <td>
                                  <form method='POST' onsubmit='return confirmDelete();'>
                                      <input type='hidden' name='deleteUserId' value='{$row['user_id']}'>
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
                      Our platform empowers traders and affiliates alike with cutting-edge tools, seamless user experiences, and unparalleled earning potential. Together, we bridge the gap between innovation and financial growth, fostering a community where every new person strengthens our mission. Let's continue to lead the charge in transforming lives and unlocking financial freedom. Thank you for your invaluable contributions—your leadership is the cornerstone of our success!
                    </p>
                  </div>
              </div>
              <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span><br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
          </footer>
      </main>
      </div>
      <script type="text/javascript">
    function activate(userId, element) {
        // Show a confirmation dialog before proceeding
        const action = element.innerHTML.trim() === 'Activate' ? 'activate' : 'deactivate';
        const confirmAction = confirm(`Are you sure you want to ${action} this user?`);

        if (confirmAction) {
            // Disable the button to prevent multiple clicks
            const button = $(element);
            button.prop('disabled', true);

            // Make the AJAX request
            $.ajax({
                url: 'updateActivationStatus.php', // Backend script
                type: 'POST',
                data: { userId: userId },
                dataType: 'json', // Expect JSON response
                success: function(data) {
                    // Re-enable the button
                    button.prop('disabled', false);

                    if (data.status === 'success') {
                        // Update button and status dynamically
                        const statusElement = button.closest('tr').find('.status').first();
                        if (data.newStatus === 1) { // Activation
                            button.text('Deactivate').removeClass('activate').addClass('deactivate');
                            statusElement.text('Active').removeClass('inactive').addClass('active');
                        } else { // Deactivation
                            button.text('Activate').removeClass('deactivate').addClass('activate');
                            statusElement.text('Inactive').removeClass('active').addClass('inactive');
                        }
                    } else {
                        alert(`Failed to update activation status: ${data.message || 'Unknown error'}`);
                    }
                },
                error: function(xhr, status, error) {
                    // Re-enable the button on error
                    button.prop('disabled', false);

                    alert('Error connecting to the server. Please try again later.');
                    console.error('AJAX Error:', status, error);
                }
            });
        } else {
            console.log('Activation/deactivation was canceled.');
        }
    }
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