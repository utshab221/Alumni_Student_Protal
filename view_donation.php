<?php
include 'db.php'; // Database connection

// --- Delete Donation if requested ---
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $sql = "DELETE FROM donation WHERE donation_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $delete_id);

    if ($stmt->execute()) {
        echo "<script>alert('Donation deleted successfully!'); window.location='view_donation.php';</script>";
    } else {
        echo "<script>alert('Error deleting donation!');</script>";
    }
}

// --- Fetch donations ---
$sql = "SELECT * FROM donation ORDER BY donation_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Donations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d3cce3, #e9e4f0);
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
        .donation-card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .donation-card img {
            max-width: 200px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .donation-card h3 {
            color: #8e44ad;
        }
        .info {
            margin: 5px 0;
            color: #333;
        }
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
        .add { background: #f0199aff; }
        .add1 { background: #0e36e9ff; }

        .delete { background: #eb1f08ff; }
        .back { background: #36ad07ff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📦 All Donations</h2>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='donation-card'>";
                echo "<h3>Donation ID: " . htmlspecialchars($row['donation_id']) . "</h3>";
                echo "<p class='info'><b>Type:</b> " . htmlspecialchars($row['donation_type']) . "</p>";
                echo "<p class='info'><b>Description:</b> " . htmlspecialchars($row['description']) . "</p>";

                if (!empty($row['image'])) {
                    echo "<img src='" . htmlspecialchars($row['image']) . "' alt='Donation Image'>";
                }

                // Add Donation Button (instead of Edit)
                echo "<br><a href='add_donation.php' class='btn add'> Submit Your Donation</a>";

                // Delete Button
                echo "<a href='view_donation.php?delete_id=" . $row['donation_id'] . "' class='btn delete' onclick=\"return confirm('Are you sure you want to delete this donation?');\">🗑 Delete</a>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; color:red;'>❌ No donations found.</p>";
        }
        ?>

        <div style="text-align: center; margin-top: 20px;">
            <a href="view.php" class="btn back">⬅ Back</a>
            <a href="donation.php" class="btn add1">➕ Create New Donation</a>
        </div>
    </div>
</body>
</html>
