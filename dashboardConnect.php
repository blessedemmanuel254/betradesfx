<?php 
include 'connection.php';
session_start();

$main_user_id = isset($_SESSION['main_user_id']) ? $_SESSION['main_user_id'] : null;
// Fetch main user data;
$stmt = $conn->prepare("SELECT firstName, lastName, username, finalPassword, registrationdate FROM users WHERE id = ?");
$stmt->bind_param("i", $main_user_id);
$stmt->execute();
$stmt->bind_result($firstName, $lastName, $username, $finalPassword, $registrationdate);
$stmt->fetch();
$stmt->close();

$date = new DateTime($registrationdate);
$formattedDate = $date->format('d-m-Y');
$username = ucfirst(strtolower($username));
$firstName = ucfirst(strtolower($firstName));
$lastName = ucfirst(strtolower($lastName));

// Check if affiliate user is logged in
$affiliate_user_id = isset($_SESSION['affiliate_user_id']) ? $_SESSION['affiliate_user_id'] : null;

/* Newsletter Section */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['newsmail'])) {
    $email = $_POST['newsmail'];

    // Check if the email already exists
    $checkStmt = $conn->prepare("SELECT COUNT(*) FROM NewsletterSubscribers WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->bind_result($count);
    $checkStmt->fetch();
    $checkStmt->close();

    if ($count > 0) {
        // Email already exists
        echo '<script>document.addEventListener("DOMContentLoaded", function() { showDuplicatePopupMessage(); });</script>';
    } else {
        // Insert the email into the database
        $stmt = $conn->prepare("INSERT INTO NewsletterSubscribers (email) VALUES (?)");
        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {
            echo '<script>document.addEventListener("DOMContentLoaded", function() { showPopupMessage(); });</script>';
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}
?>