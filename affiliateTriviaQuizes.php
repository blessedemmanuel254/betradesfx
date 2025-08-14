<?php

include 'affiliateDashConnect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="view-transition" content="same-origin">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Betrades ¬ Trivia Questions</title>
    <link rel="website icon" type="png" href="images/betradeslogo.jpg">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/Dashboard.css">
    <link rel="stylesheet" href="styles/dashMain.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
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
                        <li class="active">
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
            <div class="dashHeader">
                <div class="dashHD">
                <p class="topHeader">Bemula</p> 
                <p class="dashTitle">Trivia Questions</p>
                </div>
                <i class="fa-solid fa-gauge-high"></i>
            </div>
            <div class="triviaMainDiv">
                <p class="triviaIntro">Carefully read the instructions below before attempting the trivia questions in order to complete the questions and get the reward. Tap on the <span>Start Quiz</span> button to get started!</p>
                <div class="info_box">
                    <h1>
                        Instructions:
                    </h1>
                    <div class="info_list">
                        <div class="info">1. You will have only <span>15 seconds</span> per question.</div>
                        <div class="info">2. Once you select your answer, you can't reselect.</div>
                        <div class="info">3. You can't select any option once time goes off.</div>
                        <div class="info">4. You can't exit from the quiz while you are playing.</div>
                        <div class="info">5. You will get reward if you get all the 5 questions correct.</div>
                    </div>
                </div>
                <button id="triviaStartBtn">Start Quiz</button>
            </div>

            <!--Quiz Section-->
            <div class="quizBox">
                <header>
                    <div class="title">Trivia questions</div>
                    <div class="timer">
                        <div class="timeText">Time&nbsp;Left&nbsp;:</div>
                        <div class="timerSec">15</div>
                        <div class="timeText">sec(s)</div>
                    </div>
                </header>
                <section>
                    <div class="questionText">What does HTML stand for?</div>
                    <div class="optionList">
                        <div class="option">
                            <span>Hyper Text MarkUp Language</span>
                            <div class="icon"><i class="fa-solid fa-check"></i></div>
                        </div>
                        <div class="option">
                            <span>Hyper Text Preprocessor</span>
                            <div class="icon cross"><i class="fa-solid fa-xmark"></i></div>
                        </div>
                        <div class="option">
                            <span>Hyper Text Multiple Language</span>
                        </div>
                        <div class="option">
                            <span>Hyper Tool Multi Language</span>
                        </div>
                    </div>
                </section>

                <!--Quiz box footer-->
                <div class="triviaFooter">
                    <div class="totalQuestionsDiv">
                        <p><span>2</span>&nbsp;of&nbsp;<span>5</span> Questions</p>
                    </div>
                    <div class="tfBtns">
                        <button id="quitBtn">Exit&nbsp;Quiz</button>
                        <button id="nextBtn">Next</button>
                    </div>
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

    <!--Result Box-->
    <div class="resultBox">
        <div class="icon">
            <i class="fa-solid fa-chess-queen"></i>
        </div>
        <div class="completeText">You have completed your quiz!</div>
        <div class="scoreText">
            <p>And sorry. You got only, <span>2</span> out of <span>5</span></p>
        </div>
        <div class="buttons">
            <button class="preview">Preview</button>
            <button class="quit">Quit Quiz</button>
        </div>
    </div>
    
    <script>
        //Trivia Js
        const triviaMainDiv = document.querySelector('.triviaMainDiv');
        const quizBox = document.querySelector('.quizBox');
        const triviaStartBtn = document.getElementById('triviaStartBtn');
        const quitBtn = document.getElementById('quitBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        triviaStartBtn.addEventListener('click', function() {
          triviaMainDiv.style.display = 'none';
          quizBox.style.display = 'block';
        });
        
        quitBtn.addEventListener('click', function() {
          quizBox.style.display = 'none';
          triviaMainDiv.style.display = 'flex';
        });
    </script>
    <script src="scripts/Dashboard.js"></script>
    <script src="scripts/styles.js"></script>
</body>
</html>