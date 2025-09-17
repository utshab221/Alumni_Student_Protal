<?php
include 'db.php';

if(!isset($_GET['id'])) {
    header("Location: event_view.php");
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM event WHERE id=$id");
$row = mysqli_fetch_assoc($result);

$message = "";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    // Check if new image uploaded
    if(isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $new_image = $_FILES['image']['name'];
        $target_dir = "uploads/";
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir.$new_image);
        // Delete old image
        if(!empty($row['image']) && file_exists($target_dir.$row['image'])) {
            unlink($target_dir.$row['image']);
        }
    } else {
        $new_image = $row['image'];
    }

    $sql = "UPDATE event SET title='$title', description='$description', event_date='$event_date', location='$location', image='$new_image' WHERE id=$id";
    if(mysqli_query($conn, $sql)) {
        $message = "🎉 Event updated successfully!";
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM event WHERE id=$id"));
    } else {
        $message = "❌ Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Event</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background:#f0f2f5; padding:20px; }
.event-form { background:#fff; padding:25px; max-width:500px; margin: auto; border-radius:15px; box-shadow:0 6px 12px rgba(0,0,0,0.15);}
.event-form h2 { text-align:center; margin-bottom:20px; color:#333; }
label { font-weight:600; display:block; margin-top:10px; margin-bottom:5px; }
input, textarea { width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-bottom:15px; }
button { width:100%; padding:12px; background:#66a6ff; color:white; border:none; border-radius:10px; cursor:pointer; font-weight:bold; }
button:hover { background:#4e8ef7; }
.message { text-align:center; color:green; font-weight:bold; margin-bottom:15px; }
</style>
</head>
<body>

<div class="event-form">
<h2>Edit Event</h2>
<?php if($message): ?>
    <p class="message"><?= $message ?></p>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
    <label>Event Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

    <label>Description</label>
    <textarea name="description" rows="4" required><?= htmlspecialchars($row['description']) ?></textarea>

    <label>Date</label>
    <input type="date" name="event_date" value="<?= htmlspecialchars($row['event_date']) ?>" required>

    <label>Location</label>
    <input type="text" name="location" value="<?= htmlspecialchars($row['location']) ?>" required>

    <label>Change Image (Optional)</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit">Update Event</button>
    <a href="view_event.php"><button type="button" style="background:#777; margin-top:10px;">Back</button></a>
    
</form>
</div>

</body>
</html>
