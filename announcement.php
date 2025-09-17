<?php
include 'db.php'; // Database connection
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $announce_id = $_POST['announce_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    // Insert into database
    $sql = "INSERT INTO announcement (announce_id, title, content) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $announce_id, $title, $content);

    if ($stmt->execute()) {
        // Store success message in session
        session_start();
        $_SESSION['message'] = "<p class='success'>✅ Announcement added successfully!</p>";

        // Redirect to avoid duplicate on refresh
        header("Location: announcement.php");
        exit();
    } else {
        $message = "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}

// Retrieve message from session (if exists)
session_start();
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // clear after showing once
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Announcement</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f43caeff, #508df7ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 400px;
            animation: fadeIn 1s ease-in-out;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #444;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
        }
        input[type="text"]:focus, textarea:focus {
            border-color: #2575fc;
            outline: none;
            box-shadow: 0 0 8px rgba(37,117,252,0.5);
        }
        button, .nav-btn {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            background: linear-gradient(90deg, #f47f89ff, #f9c872ff);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-align: center;
            display: inline-block;
            text-decoration: none;
        }
        button:hover, .nav-btn:hover {
            transform: scale(1.05);
            background: linear-gradient(90deg, #c58807ff, #f2793cff);
        }
        .success, .error {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <script>
        function validateForm() {
            let announceId = document.forms["announcementForm"]["announce_id"].value.trim();
            let title = document.forms["announcementForm"]["title"].value.trim();
            let content = document.forms["announcementForm"]["content"].value.trim();

            if (announceId === "" || title === "" || content === "") {
                alert("⚠️ All fields are required!");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Add New Announcement</h2>
        <?php echo $message; ?>
        <form name="announcementForm" method="POST" onsubmit="return validateForm()">
            <label>Announce ID:</label>
            <input type="text" name="announce_id" placeholder="Enter unique ID" required>

            <label>Title:</label>
            <input type="text" name="title" placeholder="Enter announcement title" required>

            <label>Content:</label>
            <textarea name="content" rows="5" placeholder="Write announcement details..." required></textarea>

            <button type="submit">➕ Save Announcement</button>
        </form>

        <!-- Extra Buttons -->
        <a href="view.php" class="nav-btn">⬅️ Back</a>
        <a href="view_announcement.php" class="nav-btn">📢 Check Announcement</a>
    </div>
</body>
</html>
