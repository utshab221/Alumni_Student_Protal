<?php
include 'db.php'; // Database connection
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alumni_id        = $_POST['alumni_id'];
    $name             = $_POST['name'];
    $graduation_year  = $_POST['graduation_year'];
    $current_workplace= $_POST['current_workplace'];
    $position         = $_POST['position'];
    $email            = $_POST['email'];
    $social_link      = $_POST['social_link'];
    $hometown         = $_POST['hometown'];

    // Handle image upload
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    // 🔍 Check if alumni_id already exists
    $checkSql = "SELECT * FROM alumni_board2 WHERE alumni_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $alumni_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $message = "<p class='error'>⚠️ Alumni ID already exists! Please use a unique ID.</p>";
    } else {
        // Insert data into alumni_board2 table
        $sql = "INSERT INTO alumni_board2 (alumni_id, name, graduation_year, current_workplace, position, email, social_link, hometown, image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssss", $alumni_id, $name, $graduation_year, $current_workplace, $position, $email, $social_link, $hometown, $image);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Alumni added successfully!</p>";
        } else {
            $message = "<p class='error'>❌ Error: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #c3ec52, #0ba29d);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin-top: 15px;
            margin-right: 10px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .submit { background: #27ae60; }
        .back { background: #7f8c8d; }
        .view { background: #2980b9; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🧑‍🎓 Add Alumni to Board</h2>
        <?php echo $message; ?>
        <form method="POST" enctype="multipart/form-data">
            <label for="alumni_id">Alumni ID:</label>
            <input type="text" name="alumni_id" required>

            <label for="name">Name:</label>
            <input type="text" name="name" required>

            <label for="graduation_year">Graduation Year:</label>
            <input type="text" name="graduation_year" required>

            <label for="current_workplace">Current Workplace:</label>
            <input type="text" name="current_workplace">

            <label for="position">Position:</label>
            <input type="text" name="position">

            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="social_link">Social Link:</label>
            <input type="url" name="social_link">

            <label for="hometown">Hometown:</label>
            <input type="text" name="hometown">

            <label for="image">Upload Image:</label>
            <input type="file" name="image">

            <button type="submit" class="btn submit">✅ Save Alumni</button>
            <a href="view.php" class="btn back">⬅ Back</a>
            <a href="view_alumni_board.php" class="btn view">📋 View Alumni Board</a>
        </form>
    </div>
</body>
</html>
