
<!DOCTYPE html>
<html>
<head>
    <title>Alumni Dashboard</title>
    <style>
        body { font-family: Arial; background: #eea6f4ff; }
        .container { width: 90%; margin: auto; }
        .card {
            background: #f7f5c8ff; padding: 20px; margin: 15px 0;
            border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 { color: #333; }
        a.btn {
            display: inline-block; padding: 8px 14px;
            background: #f51a50ff; color: white;
            text-decoration: none; border-radius: 6px;
        }
    </style>
</head>
<body>
    <div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:20px;">
    <a href="home.php"><button style="padding:18px 35px; border:none; border-radius:8px; background:#ff2600ff; color:white; cursor:pointer; font-weight:bold;">Logout</button></a>
</div>
<div class="container">
    <h1>Welcome, Alumni!</h1>

    <div class="card">
        <h2>📅 Events & Programs</h2>
        <a href="event.php" class="btn">Add Event</a>
        <a href="view_event.php" class="btn">View Events</a>
    </div>

    <div class="card">
        <h2>📢 Announcements & News</h2>
        <a href="announcement.php" class="btn">Add Announcement</a>
        <a href="view_announcement.php" class="btn">View Announcements</a>
    </div>

    <div class="card">
        <h2>💼 Job & Internship Board</h2>
        <a href="job.php" class="btn">Post Job/Internship</a>
        <a href="job_view.php" class="btn">View Jobs</a>
    </div>

    <div class="card">
        <h2>🏆 Achievements</h2>
        <a href="achievement.php" class="btn">Add Achievement</a>
        <a href="view_achievement.php" class="btn">View Achievements</a>
    </div>

    <div class="card">
        <h2>🤝 Donations & Contributions</h2>
        <a href="donation.php" class="btn">Add Donation</a>
        <a href="view_donation.php" class="btn">View Donations</a>
    </div>

    <div class="card">
        <h2>📝 Alumni Board</h2>
        <a href="alumni_board.php" class="btn">Create Your Identity</a>
        <a href="view_alumni_board.php" class="btn">View Posts</a>
    </div>
</div>
</body>
</html>
