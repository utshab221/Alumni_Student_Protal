<?php
include 'db.php'; // Database connection

// Handle delete
if (isset($_GET['delete'])) {
    $job_id = $_GET['delete'];
    $sql = "DELETE FROM job WHERE job_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $job_id);
    $stmt->execute();
    header("Location: job_view.php"); // Refresh page after delete
    exit();
}

// Handle update
if (isset($_POST['update'])) {
    $job_id       = $_POST['job_id'];
    $job_title    = $_POST['job_title'];
    $company_name = $_POST['company_name'];
    $job_type     = $_POST['job_type'];
    $description  = $_POST['description'];
    $dateline     = $_POST['dateline'];

    $sql = "UPDATE job SET job_title=?, company_name=?, job_type=?, description=?, dateline=? WHERE job_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $job_title, $company_name, $job_type, $description, $dateline, $job_id);
    $stmt->execute();
    header("Location: job_view.php"); // Refresh page after update
    exit();
}

// Fetch all jobs
$result = $conn->query("SELECT * FROM job ORDER BY dateline ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Listings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fddb92, #d1fdff);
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
        .btn {
            padding: 8px 15px;
            margin: 5px 3px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .edit {
            background: #4caf50;
            color: #fff;
        }
        .delete {
            background: #e74c3c;
            color: #fff;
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
        .edit-form {
            background: #f4f9ff;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }
        .edit-form input, .edit-form textarea {
            width: 95%;
            margin: 8px 0;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .edit-form button {
            padding: 8px 15px;
            border: none;
            background: #2ecc71;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>💼 Job Listings</h2>
    <a class="back" href="view.php">⬅ Back</a>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="job-card">
            <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
            <small><b>Company:</b> <?php echo htmlspecialchars($row['company_name']); ?> | 
                   <b>Type:</b> <?php echo htmlspecialchars($row['job_type']); ?> | 
                   <b>Deadline:</b> <?php echo htmlspecialchars($row['dateline']); ?></small>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>

            <!-- Edit and Delete buttons -->
            <a class="btn edit" href="job_view.php?edit=<?php echo $row['job_id']; ?>">Edit</a>
            <a class="btn delete" href="job_view.php?delete=<?php echo $row['job_id']; ?>" onclick="return confirm('Are you sure you want to delete this job?');">Delete</a>

            <!-- If edit mode is active -->
            <?php if (isset($_GET['edit']) && $_GET['edit'] == $row['job_id']): ?>
                <form class="edit-form" method="post" action="job_view.php">
                    <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                    <input type="text" name="job_title" value="<?php echo htmlspecialchars($row['job_title']); ?>" required>
                    <input type="text" name="company_name" value="<?php echo htmlspecialchars($row['company_name']); ?>" required>
                    <input type="text" name="job_type" value="<?php echo htmlspecialchars($row['job_type']); ?>" required>
                    <textarea name="description" rows="3" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                    <input type="date" name="dateline" value="<?php echo htmlspecialchars($row['dateline']); ?>" required>
                    <button type="submit" name="update">Save Changes</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</body>
</html>
