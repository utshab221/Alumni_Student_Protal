<?php
// index.php - Fancy page with two buttons
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Portal</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      height: 100vh;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #fa71f8ff, #6fc1f4ff);
    }
    .container {
      text-align: center;
      background: rgba(255, 255, 255, 0.15);
      padding: 50px;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
    }
    h1 {
      color: #fff;
      margin-bottom: 40px;
      font-size: 2.2em;
      letter-spacing: 1px;
    }
    .btn {
      display: block;
      margin: 15px auto;
      padding: 15px 40px;
      font-size: 1.2em;
      font-weight: bold;
      color: #fff;
      text-decoration: none;
      border-radius: 50px;
      background: linear-gradient(90deg, #f5222cff, #f57979ff);
      transition: all 0.3s ease-in-out;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      width: 280px;
    }
    .btn:hover {
      transform: translateY(-4px) scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .btn.student {
      background: linear-gradient(90deg, #f41ba1ff, #f467daff);
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Welcome to LOGIN Portal</h1>
    <a href="alumnilogin.php" class="btn alumni">Login as Alumni</a>
    <a href="studentlogin.php" class="btn student">Login as Student</a>
  </div>
</body>
</html>
