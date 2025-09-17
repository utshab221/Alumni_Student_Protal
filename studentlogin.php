<?php
include 'db.php'; // Database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $phone = trim($_POST['phone']);

    if ($student_id && $phone) {
        // Check if student_id exists
        $idQuery = $conn->prepare("SELECT student_id FROM student WHERE student_id = ?");
        $idQuery->bind_param("s", $student_id);
        $idQuery->execute();
        $idResult = $idQuery->get_result();

        if ($idResult->num_rows > 0) {
            // Check if phone number belongs to this student
            $phoneQuery = $conn->prepare("SELECT * FROM student_phone_number WHERE student_id = ? AND phone_number = ?");
            $phoneQuery->bind_param("ss", $student_id, $phone);
            $phoneQuery->execute();
            $phoneResult = $phoneQuery->get_result();

            if ($phoneResult->num_rows > 0) {
                // ✅ Redirect to stdview.php if login successful
                header("Location: student_view.php");
                exit();
            } else {
                $message = "<p style='color:red;'>Invalid phone number ❌</p>";
            }
        } else {
            $message = "<p style='color:red;'>Invalid Student ID ❌</p>";
        }
    } else {
        $message = "<p style='color:red;'>Please fill all fields ❗</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Login</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #ea1ca2ff, #f23a3dff);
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
      background: linear-gradient(90deg, #f3090dff, #3971f3ff);
      color: #fff;
      font-size: 1.1em;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-box button:hover {
      transform: scale(1.05);
      background: linear-gradient(90deg, #fe7b6fff, #f4191cff);
    }
    .message {
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Student Login</h2>
    <form method="POST">
      <input type="text" name="student_id" placeholder="Enter Student ID" required>
      <input type="text" name="phone" placeholder="Enter Phone Number" required>
      <button type="submit">Login</button>
    </form>
    <div class="message"><?php echo $message; ?></div>
  </div>
</body>
</html>
