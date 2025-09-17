<?php
include 'db.php'; // database connection

// Handle deletion via POST
if (isset($_POST['delete_event'])) {
    $event_id = intval($_POST['event_id']); // get event_id safely

    // Delete image file first
    $img_query = "SELECT image FROM event WHERE id = $event_id";
    $img_result = mysqli_query($conn, $img_query);
    if ($img_result && mysqli_num_rows($img_result) > 0) {
        $img_row = mysqli_fetch_assoc($img_result);
        if (!empty($img_row['image']) && file_exists("uploads/" . $img_row['image'])) {
            unlink("uploads/" . $img_row['image']); // delete image file
        }
    }

    // Delete the event from the database
    $delete_query = "DELETE FROM event WHERE id = $event_id";
    mysqli_query($conn, $delete_query);
}

// Fetch all events
$sql = "SELECT * FROM event ORDER BY event_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Events</title>
<div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:20px;">
    <a href="view.php"><button style="padding:18px 35px; border:none; border-radius:8px; background:#568711; color:white; cursor:pointer; font-weight:bold;">Back</button></a>
    <a href="home.php"><button style="padding:18px 35px; border:none; border-radius:8px; background:#ff2600ff; color:white; cursor:pointer; font-weight:bold;">Logout</button></a>
</div>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f0f2f5; padding:20px; }
h1 { text-align:center; margin-bottom:30px; color:#333; }
.event-container { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:20px; }
.event-card { background:#fff; border-radius:15px; box-shadow:0px 6px 12px rgba(0,0,0,0.15); overflow:hidden; transition: transform 0.3s; }
.event-card:hover { transform: translateY(-5px); }
.event-image { width:100%; height:280px; object-fit:cover; }
.event-details { padding:15px; }
.event-details h2 { margin:0; font-size:20px; color:#444; }
.event-details p { margin:8px 0; color:#666; font-size:14px; }
.event-meta { font-size:13px; color:#999; margin-top:10px; }
.event-actions { margin-top:10px; display:flex; gap:10px; }
button { padding:8px 12px; border:none; border-radius:8px; cursor:pointer; font-weight:bold; }
.edit-btn { background:#66a6ff; color:white; }
.delete-btn { background:#ff6b6b; color:white; }
.no-events { text-align:center; font-size:18px; color:#777; margin-top:50px; }
.event-id { font-size:12px; color:#555; margin-bottom:5px; }
form { margin:0; } /* remove extra margin from form */
</style>
</head>
<body>

<h1>🎉 Upcoming & Past Events</h1>
<div class="event-container">
<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="event-card">
            <?php if(!empty($row['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Event Image" class="event-image">
            <?php else: ?>
                <img src="uploads/default.png" alt="Default Event" class="event-image">
            <?php endif; ?>
            <div class="event-details">
                <div class="event-id">Event ID: <?= htmlspecialchars($row['id']) ?></div>
                <h2><?= htmlspecialchars($row['title']) ?></h2>
                <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                <div class="event-meta">
                    📅 <?= htmlspecialchars($row['event_date']) ?><br>
                    📍 <?= htmlspecialchars($row['location']) ?>
                </div>
                <div class="event-actions">
                    <a href="edit_event.php?id=<?= $row['id'] ?>"><button class="edit-btn">Edit</button></a>

                    <!-- Delete Form -->
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
                        <input type="hidden" name="event_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="delete_event" class="delete-btn">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p class="no-events">No events found. Please add one!</p>
<?php endif; ?>
</div>

</body>
</html>
