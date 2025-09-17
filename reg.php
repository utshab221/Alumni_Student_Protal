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
      background: linear-gradient(135deg, #f009b2ff, #2575fc);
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
      background: linear-gradient(90deg, #ff512f, #dd2476);
      transition: all 0.3s ease-in-out;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      width: 280px;
    }
    .btn:hover {
      transform: translateY(-4px) scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .btn.student {
      background: linear-gradient(90deg, #36d1dc, #5b86e5);
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Welcome to Registration Portal</h1>
    <a href="user.php" class="btn alumni">Register as Alumni</a>
    <a href="student.php" class="btn student">Register as Student</a>
  </div>
</body>
</html>
