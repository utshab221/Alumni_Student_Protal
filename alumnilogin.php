<?php
include 'db.php'; // Database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($email && $phone) {
        // Check email in user table
        $emailQuery = $conn->prepare("SELECT * FROM user WHERE email = ?");
        $emailQuery->bind_param("s", $email);
        $emailQuery->execute();
        $emailResult = $emailQuery->get_result();

        // Check phone in user_phone_number table
        $phoneQuery = $conn->prepare("SELECT * FROM user_phone_number WHERE phone_number = ?");
        $phoneQuery->bind_param("s", $phone);
        $phoneQuery->execute();
        $phoneResult = $phoneQuery->get_result();

        if ($emailResult->num_rows > 0 && $phoneResult->num_rows > 0) {
    // Redirect to view.php if login successful
    header("Location: view.php");
    exit();
} else {
    $message = "<p style='color:red;'>Invalid Email or Phone Number ❌</p>";
}
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Alumni Login</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #11998e, #38ef7d);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      text-align: center;
      width: 350px;
    }
    .login-box h2 {
      margin-bottom: 20px;
      color: #333;
    }
    .login-box input {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1em;
    }
    .login-box button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(90deg, #36d1dc, #5b86e5);
      color: #fff;
      font-size: 1.1em;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-box button:hover {
      transform: scale(1.05);
      background: linear-gradient(90deg, #5b86e5, #36d1dc);
    }
    .message {
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Alumni Login</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="text" name="phone" placeholder="Enter Phone Number" required>
      <button type="submit">Login</button>
    </form>
    <div class="message"><?php echo $message; ?></div>
  </div>
</body>
</html>
