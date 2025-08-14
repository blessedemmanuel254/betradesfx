<?php

include 'dashboardConnect.php';

// Check if main user is logged in
if (!isset($_SESSION['main_user_id'])) {
  header("Location: login.php");
  exit();
}
// Check affiliate account status
$affiliate_account_status = 'No activity'; // Default status if $affiliate_user_id is not set

if (isset($affiliate_user_id)) {
  // Query to check activation_status from the s_users table
  $query = "SELECT activation_status FROM s_users WHERE user_id = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("i", $affiliate_user_id);
  $stmt->execute();
  $stmt->bind_result($activation_status);
  $stmt->fetch();
  $stmt->close();

  // Determine affiliate account status based on activation_status
  if ($activation_status === 1) {
      $affiliate_account_status = 'Active';
  } elseif ($activation_status === 0) {
      $affiliate_account_status = 'Inactive';
  } else {
      $affiliate_account_status = 'Deactivated';
  }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard~be.trades</title>
    <link rel="website icon" type="png" href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/Dashboard.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
  </head>
  <body>
    <div class="loader"></div>
    <div id="popupMessage" class="popupMessage"><i class="fa-solid fa-circle-check"></i><p>Email submitted successfully!</p></div>
    <div id="duplicatePopupMessage" class="popupMessage duplicate"><i class="fa-solid fa-triangle-exclamation"></i><p>This email is already subscribed!</p></div>
    <div class="grid-container">
      <!-- Header -->
      <header class="header">
        <div class="menu-icon" onclick="toggleDashboardSmartSidebar()">
          <span class="material-icons-outlined">menu</span>
        </div>
        <div class="header-left">
          <p class="affiliateName">Trader's Space</p>
        </div>
        <div class="header-right">
          <?php echo $firstName[0]; echo $lastName[0]; ?>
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
                        <li class="active">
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
              <p class="topHeader">Home</p>
              <p class="dashTitle">Dashboard</p>
            </div>
            <i class="fa-solid fa-chart-column"></i>
          </div>
              
          <div class="dashBrivian">
            <div class="accounth3AndDetails">
              <h3>Hi <span><?php echo $firstName;?> <?php echo $lastName; ?></span>, <br>It's nice seeing you! Welcome to Dash! Explore powerful tools for trading insights and financial data analysis.</h3>
              <div class="accountStatusDiv">
                <div class="head">
                  <h2>Account Details</h2>
                  <i class="far fa-id-card"></i>
                </div>
                <div class="body">
                  <p>Account status</p>
                  <div class="statusDiv">
                    <p>Active</p>
                    <div class="active"></div>
                  </div>
                </div>
                <div class="body">
                  <p>Affiliate account status</p>
                  <div class="statusDiv">
                    <p><?php echo $affiliate_account_status; ?></p>
                    <div class="<?php echo strtolower($affiliate_account_status); ?>"></div>
                  </div>
                </div> 
                <div class="body">
                  <p>Mentorship</p>
                  <p>Not enrolled</p>
                </div>
                <div class="body">
                  <p>Country</p>
                  <p><?php echo $countrySelect; ?></p>
                </div>
                <div class="body">
                  <p>Registration date</p>
                  <p><?php echo $formattedDate; ?></p>
                </div>
              </div>

              <h1>Betrades wishes you a happy exploring and successful trading ahead!</h1>
            </div>
            
            <div class="accountAnalytics">
              <h1>Analytics</h1>
              <div class="analyticsChild">
                <div class="childDetails">
                  <i class="fa-solid fa-comment-medical" style="color: #ff8c00bb"></i>
                  <p>Free Course Progress</p>
                  <h4>STILL</h4>
                  <p>Not yet started</p>
                </div>
                <div class="progressInSection">
                  0%
                </div>
              </div>
              <div class="analyticsChild">
                <div class="childDetails">
                  <i class="fa-solid fa-circle-dollar-to-slot" style="color: green"></i>
                  <p>Mentorship Course Progress</p>
                  <h4>STILL</h4>
                  <p>Not yet started</p>
                </div>
                <div class="progressInSection">
                  0%
                </div>
              </div>
              <div class="analyticsChild affiliate">
                <div class="head">
                  <h4>Affiliate&nbsp;Progress</h4>
                  <i class="fa-regular fa-circle-user"></i>
                </div>
                <div class="body">
                  <p style="color: red;">Expenses</p>
                  <p><?php echo $currency;?> <?php echo $capital;?></p>
                </div>
                <div class="body">
                  <p style="color: green;">Profit</p>
                  <p>0%</p>
                </div>
              </div>
            </div>
          </div><!--Testimonials-->
          <section class="testimonials dashboard">
            <h2>WHAT OUR STUDENTS HAVE TO SAY.</h2>
            <div class="testimonialRoot">
              <div class="testimonial">
                <div class="testimonial-author">
                  <img src="images/jane-profile.jpg" alt="Author Image">
                  <div class="testimonialTrader">
                    <h4>Jane&nbsp;Smith</h4>
                    <p>Forex Enthusiast</p>
                  </div>
                </div>
                <div class="rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                </div>
                <div class="testimonial-content">
                  <div class="testmonialsP">
                    <p>Amazing platform! The instructors are very knowledgeable and supportive. I learned so much about forex trading and can now make informed trading decisions.</p>
                  </div>
                </div>
              </div>
      
              <div class="testimonial">
                <div class="testimonial-author">
                  <img src="images/profile-image.jpg" alt="Author Image">
                  <div class="testimonialTrader">
                    <h4>John&nbsp;Dior</h4>
                    <p>Trader</p>
                  </div>
                </div>
                <div class="rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star">★</span>
                </div>
                <div class="testimonial-content">
                  <div class="testmonialsP">
                    <p>The forex trading lessons on betrades were comprehensive and easy to follow. The platform made learning enjoyable, and I feel much more confident now! Am so greatful.</p>
                  </div>
                </div>
              </div>
      
              <div class="testimonial">
                <div class="testimonial-author">
                  <img src="images/michael-profile.jpg" alt="Author Image">
                  <div class="testimonialTrader">
                    <h4>Michael&nbsp;Lee</h4>
                    <p>Professional&nbsp;Trader</p>
                  </div>
                </div>
                <div class="rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                </div>
                <div class="testimonial-content">
                  <div class="testmonialsP">
                    <p>Your platform has transformed my approach to forex trading. The detailed lessons and practical tips have been so valuable. I highly recommend this platform to serious traders.</p>
                  </div>
                </div>
              </div>
      
              <div class="testimonial">
                <div class="testimonial-author">
                  <img src="images/susan-profile.webp" alt="Author Image">
                  <div class="testimonialTrader">
                    <h4>Susan&nbsp;Wanjiru</h4>
                    <p>New&nbsp;Trader</p>
                  </div>
                </div>
                <div class="rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star">★</span>
                </div>
                <div class="testimonial-content">
                  <div class="testmonialsP">
                    <p>I was a beginner in forex trading, but this website made it easy to understand and start trading confidently. The community is also very supportive and helpful. Thanks alot.</p>
                  </div>
                </div>
              </div>
      
              <div class="testimonial">
                <div class="testimonial-author">
                  <img src="images/emily-profile.jpg" alt="Author Image">
                  <div class="testimonialTrader">
                    <h4>Emily&nbsp;Clark</h4>
                    <p>Financial&nbsp;Analyst</p>
                  </div>
                </div>
                <div class="rating">
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                  <span class="star filled">★</span>
                </div>
                <div class="testimonial-content">
                  <div class="testmonialsP">
                    <p>The interactive lessons and real-world examples on Betrades helped me understand trading in detail. I appreciate the effort you put into making this platform so effective.</p>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <form class="emailBox" method="POST">
            <p>Leave your Email to receive our Newsletter.</p>
            <div class="newsletterEmail">
                <input name="newsmail" class="email-input" type="email" placeholder="Enter your email" required>
                <input type="submit" value="Submit">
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
              <p class="ultimateBottom">COPYRIGHT &copy; 2024/<span>2025</span> <span>BETRADES </span>&#8226;<br>ALL RIGHTS RESERVED.<br>Site built with <i class="fa-solid fa-heart-circle-check"></i> by <a href="https://www.instagram.com/blessedemmanuel254">Blessed's Tech Coders</a>.</p>
          </footer>
        </div>
      </main>

    </div>

    <!-- Custom JS -->
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
  </body>
</html>