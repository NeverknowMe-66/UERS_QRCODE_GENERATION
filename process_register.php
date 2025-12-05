<?php
include "db.php"; // Make sure $conn is defined in db.php

if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $pass     = $_POST['password'];

    // Validate fields
    if (empty($username) || empty($email) || empty($phone) || empty($pass)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Hash password & create OTP
    $hashed = password_hash($pass, PASSWORD_BCRYPT);
    $otp = rand(100000, 999999);

    // Insert into database safely
    $stmt = $conn->prepare("INSERT INTO users (Username, Email, Phone_Number, Password, otp, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssis", $username, $email, $phone, $hashed, $otp);
    
    if ($stmt->execute()) {
        $user_id = $stmt->insert_id;

        // Generate QR Code
        require_once('phpqrcode/lib/qrlib.php'); // Full library
    
        $token = base64_encode($user_id);
        QRcode::png($token, "qrcodes/$user_id.png", 'L', 4, 2);

        // Send OTP Email
        mail($email, "Your OTP Code", "Your OTP is: $otp");

        // Redirect to verification page
        header("Location: verify.php?id=$user_id");
        exit();
    } else {
        die("Database error: " . $stmt->error);
    }

    $stmt->close();
}
?>
