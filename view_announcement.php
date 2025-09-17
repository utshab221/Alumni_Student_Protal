<?php
include 'db.php'; // Database connection
$message = "";

// Handle Delete
if (isset($_GET['delete'])) {
    $announce_id = $_GET['delete'];
    $sql = "DELETE FROM announcement WHERE announce_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $announce_id);
    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Announcement deleted successfully!</p>";
    } else {
        $message = "<p class='error'>❌ Error deleting: " . $conn->error . "</p>";
    }
}

// Handle Edit (Update)
if (isset($_POST['update'])) {
    $announce_id = $_POST['announce_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "UPDATE announcement SET title=?, content=? WHERE announce_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $announce_id);

    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Announcement updated successfully!</p>";
    } else {
        $message = "<p class='error'>❌ Error updating: " . $conn->error . "</p>";
    }
}

// Fetch announcements
$result = $conn->query("SELECT * FROM announcement ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Announcements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f56ce3ff, #e471f3ff);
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
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
            color: #555;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            margin-right: 8px;
            cursor: pointer;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }
        .edit-btn { background: #007bff; }
        .delete-btn { background: #dc3545; }
        .update-btn { background: #28a745; margin-top: 10px; }
        .cancel-btn { background: #6c757d; margin-top: 10px; }
        .success, .error {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <script>
        function toggleEdit(id) {
            let form = document.getElementById("form-" + id);
            let display = document.getElementById("display-" + id);
            if (form.style.display === "none") {
                form.style.display = "block";
                display.style.display = "none";
            } else {
                form.style.display = "none";
                display.style.display = "block";
            }
        }
    </script>
</head>
<body>
    <h2>📢 All Announcements</h2>
    <?php echo $message; ?>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="announcement">
            <!-- Display mode -->
            <div id="display-<?php echo $row['announce_id']; ?>">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <small><b>ID:</b> <?php echo $row['announce_id']; ?></small>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                <button class="btn edit-btn" onclick="toggleEdit('<?php echo $row['announce_id']; ?>')">✏️ Edit</button>
                <a href="?delete=<?php echo $row['announce_id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this announcement?');">🗑 Delete</a>
            </div>

            <!-- Edit form -->
            <form id="form-<?php echo $row['announce_id']; ?>" method="POST" style="display:none;">
                <input type="hidden" name="announce_id" value="<?php echo $row['announce_id']; ?>">
                <label>Title:</label><br>
                <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required><br><br>
                <label>Content:</label><br>
                <textarea name="content" rows="4" required><?php echo htmlspecialchars($row['content']); ?></textarea><br>
                <button type="submit" name="update" class="btn update-btn">💾 Update</button>
                <button type="button" onclick="toggleEdit('<?php echo $row['announce_id']; ?>')" class="btn cancel-btn">❌ Cancel</button>
            </form>
        </div>
    <?php endwhile; ?>
</body>
</html>
<div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:20px;">
    <a href="view.php"><button style="padding:18px 35px; border:none; border-radius:8px; background:#568711; color:white; cursor:pointer; font-weight:bold;">Back</button></a>
    <a href="home.php"><button style="padding:18px 35px; border:none; border-radius:8px; background:#ff2600ff; color:white; cursor:pointer; font-weight:bold;">Logout</button></a>
</div>