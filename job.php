<?php
include 'db.php'; // Database connection

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $job_id       = $_POST['job_id'];
    $job_title    = $_POST['job_title'];
    $company_name = $_POST['company_name'];
    $job_type     = $_POST['job_type'];
    $description  = $_POST['description'];
    $dateline     = $_POST['dateline'];

    // Insert into database
    $sql = "INSERT INTO job (job_id, job_title, company_name, job_type, description, dateline) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $job_id, $job_title, $company_name, $job_type, $description, $dateline);

    if ($stmt->execute()) {
        $message = "<p class='success'>✅ Job added successfully!</p>";
    } else {
        $message = "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Job</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ed4ecdff, #f1f13aff);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 450px;
            animation: fadeIn 0.8s ease-in-out;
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
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
        }
        input:focus, textarea:focus, select:focus {
            border-color: #f76b1c;
            outline: none;
            box-shadow: 0 0 8px rgba(247,107,28,0.5);
        }
        button, .nav-btn {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            background: linear-gradient(90deg, #ff512f, #dd2476);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        button:hover, .nav-btn:hover {
            transform: scale(1.05);
            background: linear-gradient(90deg, #dd2476, #ff512f);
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
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Post a Job</h2>
        <?php echo $message; ?>
        <form method="POST">
            <label>Job ID:</label>
            <input type="text" name="job_id" placeholder="Enter Job ID" required>

            <label>Job Title:</label>
            <input type="text" name="job_title" placeholder="Enter Job Title" required>

            <label>Company Name:</label>
            <input type="text" name="company_name" placeholder="Enter Company Name" required>

            <label>Job Type:</label>
            <select name="job_type" required>
                <option value="">-- Select Type --</option>
                <option value="Full Time">Full Time</option>
                <option value="Part Time">Part Time</option>
                <option value="Internship">Internship</option>
                <option value="Contract">Contract</option>
            </select>

            <label>Description:</label>
            <textarea name="description" rows="4" placeholder="Write job details..." required></textarea>

            <label>Deadline:</label>
            <input type="date" name="dateline" required>

            <button type="submit">➕ Save Job</button>
        </form>

        <!-- Extra Buttons -->
        <a href="view.php" class="nav-btn">⬅️ Back</a>
        <a href="job_view.php" class="nav-btn">📋 View Jobs</a>
    </div>
</body>
</html>
