<?php
include 'db.php'; // Database connection
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $donation_id   = $_POST['donation_id'];
    $donation_type = $_POST['donation_type'];
    $description   = $_POST['description'];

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

    // 🔹 Check if donation_id already exists
    $checkSql = "SELECT * FROM donation WHERE donation_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $donation_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        $message = "<p class='error'>⚠️ Donation with this ID already saved, Create new donation</p>";
    } else {
        // Insert into DB
        $sql = "INSERT INTO donation (donation_id, donation_type, description, image) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $donation_id, $donation_type, $description, $image);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Donation added successfully!</p>";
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
    <title>Donation Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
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
            color: #2c3e50;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }
        input, select, textarea {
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
        <h2>🙏 Donation Form</h2>
        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Donation ID:</label>
            <input type="text" name="donation_id" required>

            <label>Donation Type:</label>
            <select name="donation_type" required>
                <option value="">-- Select Donation Type --</option>
                <option value="Money">Money</option>
                <option value="Food">Food</option>
                <option value="Cloth">Cloth</option>
                <option value="Books">Books</option>
                <option value="Equipment">Equipment</option>
                <option value="Others">Others</option>
            </select>

            <label>Description:</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Upload Image:</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" class="btn submit">Submit Donation</button>
            <a href="student_view.php" class="btn back">⬅ Back</a>
            <a href="std_donation_view.php" class="btn view">📜 View Donations</a>
        </form>
    </div>
</body>
</html>
