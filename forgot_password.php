<?php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('db.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Make sure PHPMailer is installed (you can get it with composer)
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Step 1: Send OTP
    if (isset($_POST['email']) && !isset($_POST['otp'])) {
        $email = trim($_POST['email']);
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            $otp = rand(100000, 999999);
            $_SESSION['reset_email'] = $email;
            $_SESSION['otp'] = $otp;

            // Save OTP in DB
            $conn->query("UPDATE users SET otp='$otp' WHERE email='$email'");

            // Send OTP via email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'your_email@gmail.com'; // 🔹 your Gmail
                $mail->Password = 'your_app_password';   // 🔹 use App Password (not Gmail password)
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('your_email@gmail.com', 'Password Reset System');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your OTP for Password Reset';
                $mail->Body = "<h3>Your OTP Code is: <b>$otp</b></h3><p>This OTP is valid for 10 minutes.</p>";

                $mail->send();
                $message = "OTP sent successfully to your email.";
            } catch (Exception $e) {
                $message = "Error sending email: {$mail->ErrorInfo}";
            }
        } else {
            $message = "Email not found!";
        }
    }

    // Step 2: Verify OTP and reset password
    if (isset($_POST['otp']) && isset($_POST['new_password'])) {
        $otp = trim($_POST['otp']);
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        $verify = "SELECT * FROM users WHERE email='$email' AND otp='$otp'";
        $result = $conn->query($verify);

        if ($result->num_rows > 0) {
            $conn->query("UPDATE users SET password='$new_password', otp=NULL WHERE email='$email'");
            unset($_SESSION['reset_email'], $_SESSION['otp']);
            echo "<script>alert('Password reset successful! You can now log in.'); window.location='login.php';</script>";
        } else {
            $message = "Invalid OTP. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #667eea, #764ba2);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  overflow: hidden;
}
.container {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 40px 35px;
  width: 350px;
  text-align: center;
  color: white;
  box-shadow: 0 0 20px rgba(0,0,0,0.2);
}
input {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: none;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.9);
  outline: none;
  font-size: 15px;
}
button {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #6a11cb, #2575fc);
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 600;
  margin-top: 10px;
}
button:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 15px rgba(0,0,0,0.2);
}
p { margin-top: 10px; font-size: 14px; }
a { color: #ffdf5d; text-decoration: none; font-weight: bold; }
a:hover { text-decoration: underline; }
.message {
  background: rgba(255,255,255,0.2);
  padding: 10px;
  border-radius: 10px;
  margin-bottom: 10px;
}
</style>
</head>
<body>
  <div class="container">
    <h2>🔑 Reset Password</h2>
    <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>

    <?php if (!isset($_SESSION['otp'])): ?>
      <form method="POST">
        <input type="email" name="email" placeholder="Enter your Email" required><br>
        <button type="submit">Send OTP</button>
        <p><a href="login.php">Back to Login</a></p>
      </form>
    <?php else: ?>
      <form method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required><br>
        <input type="password" name="new_password" placeholder="Enter New Password" required><br>
        <button type="submit">Reset Password</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
