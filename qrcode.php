<?php
include "db.php"; // Make sure $conn is defined

// Get user ID from URL
if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$user_id = intval($_GET['id']);

// Check if user exists and is verified
$sql = "SELECT * FROM users WHERE userID = $user_id AND status='verified'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    die("User not found or not verified.");
}

// Fetch user info
$user = mysqli_fetch_assoc($result);

// Include PHP QR Code library
require_once('phpqrcode/lib/qrlib.php');

// Ensure folder exists
if (!file_exists('qrcodes')) {
    mkdir('qrcodes', 0777, true);
}

// Prepare user info as JSON
$user_info = [
    'userID'   => $user['userID'],
    'username' => $user['Username'],
    'email'    => $user['Email'],
    'phone'    => $user['Phone_Number']
];

$token = json_encode($user_info); // Convert array to JSON

// Generate QR code and save to file
$filename = "qrcodes/user_$user_id.png";
QRcode::png($token, $filename, 'L', 6, 2);

// Display the QR code on the page
echo "<h2>QR Code for User: {$user['Username']}</h2>";
echo "<img src='$filename' alt='QR Code'>";
echo "<p>Scan this QR code to see user info.</p>";
