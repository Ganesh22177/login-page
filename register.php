<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check if username or email exists
    $check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        echo "<script>alert('Username or Email already exists!');</script>";
    } else {
        $sql = "INSERT INTO users (username, email, phone, password) VALUES ('$username', '$email', '$phone', '$password')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration successful! You can now log in.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
    
    * { box-sizing: border-box; margin: 0; padding: 0; }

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
      position: relative;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 40px 35px;
      width: 380px;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      animation: fadeIn 1s ease;
      text-align: center;
    }

    .container h2 {
      color: #fff;
      margin-bottom: 20px;
      font-weight: 600;
      letter-spacing: 1px;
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
      transition: all 0.3s ease;
    }

    input:focus {
      transform: scale(1.03);
      box-shadow: 0 0 8px #fff;
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 10px;
      background: #6a11cb;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 600;
    }

    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    }

    p {
      margin-top: 15px;
      color: #fff;
      font-size: 14px;
    }

    a {
      color: #ffdf5d;
      text-decoration: none;
      font-weight: bold;
    }

    a:hover { text-decoration: underline; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .bubbles {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0; left: 0;
      overflow: hidden;
      z-index: -1;
    }

    .bubbles span {
      position: absolute;
      display: block;
      width: 20px;
      height: 20px;
      background: rgba(255,255,255,0.3);
      animation: rise 25s linear infinite;
      bottom: -150px;
      border-radius: 50%;
    }

    .bubbles span:nth-child(1){ left: 10%; animation-delay: 0s; width: 40px; height: 40px; }
    .bubbles span:nth-child(2){ left: 20%; animation-delay: 2s; animation-duration: 18s; }
    .bubbles span:nth-child(3){ left: 25%; animation-delay: 4s; }
    .bubbles span:nth-child(4){ left: 40%; animation-delay: 0s; animation-duration: 20s; width: 60px; height: 60px; }
    .bubbles span:nth-child(5){ left: 70%; animation-delay: 3s; }
    .bubbles span:nth-child(6){ left: 80%; animation-delay: 7s; animation-duration: 22s; }
    .bubbles span:nth-child(7){ left: 90%; animation-delay: 5s; width: 45px; height: 45px; }

    @keyframes rise {
      0% { transform: translateY(0) scale(1); opacity: 1; }
      100% { transform: translateY(-800px) scale(1.3); opacity: 0; }
    }
  </style>
</head>
<body>
  <div class="bubbles">
    <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
  </div>

  <div class="container">
    <h2>✨ Create Account</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="email" name="email" placeholder="Email Address" required><br>
      <input type="text" name="phone" placeholder="Phone Number" pattern="[0-9]{10}" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Register</button>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
</body>
</html>
