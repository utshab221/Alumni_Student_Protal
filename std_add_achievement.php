<?php
include 'db.php'; // Database connection
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $achievement_id   = $_POST['achievement_id'];
    $name             = $_POST['name'];
    $std_id           = $_POST['std_id'];
    $department       = $_POST['department'];
    $title            = $_POST['title'];
    $description      = $_POST['description'];
    $achievement_date = $_POST['achievement_date'];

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

    // Insert into DB
    $sql = "INSERT INTO achievement (achievement_id, name, std_id, department, title, description, achievement_date, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $achievement_id, $name, $std_id, $department, $title, $description, $achievement_date, $image);

    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Achievement added successfully!</p>";
    } else {
        $message = "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Achievement Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #c9ffbf, #ffafbd);
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 600px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 12px 5px 0 0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: #fff;
            font-size: 14px;
            text-decoration: none;
        }
        .submit { background: #27ae60; }
        .back { background: #3498db; }
        .view { background: #8e44ad; }
        .message { text-align: center; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🏆 Student Achievement Submission</h2>
        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Achievement ID:</label>
            <input type="text" name="achievement_id" required>

            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Student ID:</label>
            <input type="text" name="std_id" required>

            <label>Department:</label>
            <input type="text" name="department" required>

            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Description:</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Achievement Date:</label>
            <input type="date" name="achievement_date" required>

            <label>Upload Image:</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" class="btn submit">Submit</button>
            <a href="student_view.php" class="btn back">⬅ Back</a>
            <a href="std_achievement_view.php" class="btn view">📜 View Achievement</a>
        </form>
    </div>
</body>
</html>
