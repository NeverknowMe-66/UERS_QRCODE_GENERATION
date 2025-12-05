<?php
include "db.php";

// Get user ID from URL
if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$user_id = intval($_GET['id']);

// Handle OTP submission
if (isset($_POST['verify'])) {
    $otp = trim($_POST['otp']);

    if (empty($otp)) {
        echo "Please enter the OTP.";
    } else {
        // Check OTP from database
        $sql = "SELECT otp FROM users WHERE userID = $user_id LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            if ($row['otp'] == $otp) {
                // Update user status to verified
                $update = "UPDATE users SET status='verified' WHERE userID=$user_id";
                mysqli_query($conn, $update);

                echo "<h3>Account verified successfully!</h3>";
                header("Location: qrcode.php?id=$user_id");
                exit();

            } else {
                echo "<p style='color:red;'>Incorrect OTP. Try again.</p>";
            }
        } else {
            echo "User not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
</head>
<body>

<h2>Verify Your Account</h2>
<p>Enter the OTP sent to your email:</p>

<form method="POST">
    <input type="text" name="otp" placeholder="Enter OTP"><br><br>
    <button type="submit" name="verify">Verify</button>
</form>

</body>
</html>
