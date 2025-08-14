<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'connection.php';

// Check if admin user is logged in
if (!isset($_SESSION['admin_user_id'])) {
  header("Location: adminLogin.php");
  exit();
}

// admin user data
$admin_user_id = $_SESSION['admin_user_id'];
$stmt = $conn->prepare("SELECT admin_firstName, admin_lastName, username, finalPassword, registrationdate FROM admin_details WHERE id = ?");
$stmt->bind_param("i", $admin_user_id);
$stmt->execute();
$stmt->bind_result($admin_firstName, $admin_lastName, $username, $finalPassword, $registrationdate);
$stmt->fetch();
$stmt->close();

$date = new DateTime($registrationdate);
$formattedDate = $date->format('d-m-Y');
$username = ucfirst(strtolower($username));
$admin_firstName = strtoupper($admin_firstName);
$admin_lastName = strtoupper($admin_lastName);
?>