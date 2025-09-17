<?php
include 'db.php'; // Database connection

$message = "";

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $sql = "DELETE FROM achievement WHERE achievement_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $delete_id);

    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Achievement deleted successfully!</p>";
    } else {
        $message = "<p class='error'>❌ Error deleting: " . $conn->error . "</p>";
    }
}

// Handle edit request (update achievement)
if (isset($_POST['update'])) {
    $achievement_id   = $_POST['achievement_id'];
    $title            = $_POST['title'];
    $description      = $_POST['description'];
    $achievement_date = $_POST['achievement_date'];

    // If new image uploaded
    $image = $_POST['old_image'];
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $sql = "UPDATE achievement SET title=?, description=?, achievement_date=?, image=? WHERE achievement_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $title, $description, $achievement_date, $image, $achievement_id);

    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Achievement updated successfully!</p>";
    } else {
        $message = "<p class='error'>❌ Error updating: " . $conn->error . "</p>";
    }
}

// Fetch all achievements
$sql = "SELECT * FROM achievement ORDER BY achievement_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Achievements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #337e40ef, #60943bd6);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #f9f8f8ff;
        }
        .achievement-card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .achievement-card img {
            max-width: 200px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .achievement-card h3 {
            color: #e67e22;
        }
        .info { margin: 5px 0; }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            margin: 8px 5px 0 0;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .edit { background: #f39c12; }
        .delete { background: #e74c3c; }
        .back { background: #f30de4ff; }
        .add { background: #2e2beeff; }
        .message { text-align: center; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
        .edit-form {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        .edit-form input, .edit-form textarea {
            width: 100%;
            margin-top: 6px;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🏆 Manage Achievements</h2>
    <?php echo $message; ?>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='achievement-card'>";
            echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<p class='info'><b>Achievement ID:</b> " . htmlspecialchars($row['achievement_id']) . "</p>";
            echo "<p class='info'><b>Name:</b> " . htmlspecialchars($row['name']) . "</p>";
            echo "<p class='info'><b>Student ID:</b> " . htmlspecialchars($row['std_id']) . "</p>";
            echo "<p class='info'><b>Department:</b> " . htmlspecialchars($row['department']) . "</p>";
            echo "<p class='info'><b>Description:</b> " . htmlspecialchars($row['description']) . "</p>";
            echo "<p class='info'><b>Date:</b> " . htmlspecialchars($row['achievement_date']) . "</p>";

            if (!empty($row['image'])) {
                echo "<img src='" . htmlspecialchars($row['image']) . "' alt='Achievement Image'>";
            }

            // Edit & Delete buttons
            echo "<div>";
            echo "<a href='?edit=" . $row['achievement_id'] . "' class='btn edit'>✏ Edit</a>";
            echo "<a href='?delete=" . $row['achievement_id'] . "' class='btn delete' onclick=\"return confirm('Are you sure?');\">🗑 Delete</a>";
            echo "</div>";

            // If editing this achievement
            if (isset($_GET['edit']) && $_GET['edit'] == $row['achievement_id']) {
                echo "<form method='POST' enctype='multipart/form-data' class='edit-form'>";
                echo "<input type='hidden' name='achievement_id' value='" . $row['achievement_id'] . "'>";
                echo "<input type='hidden' name='old_image' value='" . $row['image'] . "'>";

                echo "<label>Title:</label>";
                echo "<input type='text' name='title' value='" . htmlspecialchars($row['title']) . "' required>";

                echo "<label>Description:</label>";
                echo "<textarea name='description' required>" . htmlspecialchars($row['description']) . "</textarea>";

                echo "<label>Date:</label>";
                echo "<input type='date' name='achievement_date' value='" . $row['achievement_date'] . "' required>";

                echo "<label>Upload New Image:</label>";
                echo "<input type='file' name='image' accept='image/*'>";

                echo "<button type='submit' name='update' class='btn edit'>💾 Save Changes</button>";
                echo "</form>";
            }

            echo "</div>";
        }
    } else {
        echo "<p style='text-align:center; color:red;'>❌ No achievements found.</p>";
    }
    ?>

    <div style="text-align: center; margin-top: 20px;">
        <a href="view.php" class="btn back">⬅ Back</a>
        <a href="achievement.php" class="btn add">➕ Add Achievement</a>
    </div>
</div>
</body>
</html>
