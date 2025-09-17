<?php
include 'db.php'; // Database connection
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $achievement_id   = $_POST['achievement_id'];
    $title            = $_POST['title'];
    $description      = $_POST['description'];
    $achievement_date = $_POST['achievement_date'];

    // Handle image upload
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // create uploads folder if not exist
        }
        $image = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    // Insert into DB
    $sql = "INSERT INTO achievement (achievement_id, title, description, achievement_date, image) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $achievement_id, $title, $description, $achievement_date, $image);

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
    <title>Add Achievement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f6d365, #fda085);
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
        }
        .submit { background: #27ae60; }
        .back { background: #3498db; text-decoration: none; }
        .view { background: #8e44ad; text-decoration: none; }
        .message { text-align: center; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🏆 Add Achievement</h2>
        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Achievement ID:</label>
            <input type="text" name="achievement_id" required>

            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Description:</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Achievement Date:</label>
            <input type="date" name="achievement_date" required>

            <label>Upload Image:</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" class="btn submit">Submit</button>
            <a href="view.php" class="btn back">⬅ Back</a>
            <a href="view_achievement.php" class="btn view">📜 View Achievement</a>
        </form>
    </div>
</body>
</html>
