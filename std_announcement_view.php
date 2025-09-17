<?php
include 'db.php'; // Database connection

// Fetch announcements
$result = $conn->query("SELECT * FROM announcement ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student View - Announcements</title>
    <div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:20px;">
    <a href="student_view.php"><button style="padding:18px 35px; border:none; border-radius:8px; background:#568711; color:white; cursor:pointer; font-weight:bold;">Back</button></a>
</div>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .announcement {
            background: #fff;
            padding: 20px;
            margin: 15px auto;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            width: 600px;
            animation: fadeIn 0.8s ease;
        }
        .announcement h3 {
            margin: 0;
            color: #222;
        }
        .announcement small {
            color: #888;
        }
        .announcement p {
            margin: 10px 0;
            color: #444;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <h2>📢 Student Announcements</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="announcement">
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
        </div>
    <?php endwhile; ?>
</body>
</html>
