<?php
include 'db.php'; // Database connection

// Fetch all jobs
$result = $conn->query("SELECT * FROM job ORDER BY dateline ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Job View</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d4fc79, #96e6a1);
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #222;
        }
        .job-card {
            background: #fff;
            padding: 20px;
            margin: 15px auto;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            width: 650px;
            animation: fadeIn 0.6s ease;
        }
        .job-card h3 {
            margin: 0;
            color: #333;
        }
        .job-card small {
            color: #666;
        }
        .job-card p {
            margin: 10px 0;
            color: #444;
        }
        .back {
            display: inline-block;
            margin: 15px;
            text-decoration: none;
            padding: 10px 20px;
            background: #3498db;
            color: #fff;
            border-radius: 8px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <h2>💼 Available Job Opportunities</h2>
    <a class="back" href="student_view.php">⬅ Back</a>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="job-card">
            <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
            <small><b>Company:</b> <?php echo htmlspecialchars($row['company_name']); ?> | 
                   <b>Type:</b> <?php echo htmlspecialchars($row['job_type']); ?> | 
                   <b>Deadline:</b> <?php echo htmlspecialchars($row['dateline']); ?></small>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
        </div>
    <?php endwhile; ?>
</body>
</html>
