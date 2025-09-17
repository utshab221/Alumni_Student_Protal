<?php
include 'db.php'; // Database connection

// Fetch achievements from DB
$sql = "SELECT * FROM achievement ORDER BY achievement_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Achievements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f6d365, #fda085);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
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
        .info {
            margin: 5px 0;
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            margin-top: 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .back { background: #3498db; }
        .add { background: #27ae60; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🎓 Student Achievements</h2>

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

                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; color:red;'>❌ No achievements found.</p>";
        }
        ?>

        <div style="text-align: center; margin-top: 20px;">
            <a href="student_view.php" class="btn back">⬅ Back</a>
            <a href="std_add_achievement.php" class="btn add">➕ Add Achievement</a>
        </div>
    </div>
</body>
</html>
