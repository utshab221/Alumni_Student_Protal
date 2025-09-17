<?php
include 'db.php'; // database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id    = $_POST['event_id'];
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $event_date  = $_POST['event_date'];
    $location    = $_POST['location'];
    $image       = $_FILES['image']['name'];

    // image upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

    $sql = "INSERT INTO event (event_id, title, description, event_date, location, image) 
            VALUES ('$event_id', '$title', '$description', '$event_date', '$location', '$image')";

    if (mysqli_query($conn, $sql)) {
        $message = "🎉 Event added successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #560545ff 0%, #31075dff 100%);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 30% 60%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 70% 30%, rgba(255, 119, 198, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        .event-form {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 500px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .event-form:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }
        
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        label {
            font-weight: 500;
            display: block;
            margin-top: 15px;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
        }
        
        input, textarea {
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            margin-bottom: 18px;
            transition: all 0.3s ease;
            color: white;
            font-size: 0.95rem;
        }
        
        input::placeholder, textarea::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        input:focus, textarea:focus {
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.15);
            outline: none;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3050e2ff 0%, #8721edff 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        button:hover {
            background: linear-gradient(135deg, #9f4ff0ff 0%, #3253e8ff 100%);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .message {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            padding: 12px;
            border-radius: 12px;
            background: rgba(76, 175, 80, 0.9);
            color: white;
            animation: fadeIn 0.5s ease;
        }
        
        .error {
            background: rgba(244, 67, 54, 0.9) !important;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .nav-buttons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .nav-btn {
            flex: 1;
            padding: 14px;
            text-decoration: none;
            text-align: center;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .back-btn {
            background: rgba(12, 186, 217, 0.74);
            color: hsla(120, 96%, 50%, 0.98);
            border: 1px solid rgba(36, 243, 91, 0.2);
        }
        
        .back-btn:hover {
            background: rgba(92, 249, 108, 0.25);
            transform: translateY(-2px);
            color: blue;
        }
        
        .logout-btn {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }
        
        .logout-btn:hover {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }
        
        /* Mobile responsive */
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
            
            .event-form {
                padding: 30px 25px;
            }
            
            h2 {
                font-size: 1.5rem;
                margin-bottom: 25px;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="event-form">
    <h2>✨ Add New Event</h2>

    <?php if ($message): ?>
        <p class="message <?= strpos($message, 'Error') !== false ? 'error' : '' ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
        <label>Event ID</label>
        <input type="text" name="event_id" id="event_id" placeholder="Enter unique event ID" required>
        
        <label>Event Title</label>
        <input type="text" name="title" id="title" placeholder="Enter event title" required>

        <label>Description</label>
        <textarea name="description" id="description" rows="4" placeholder="Describe the event..." required></textarea>

        <label>Date</label>
        <input type="date" name="event_date" id="event_date" required>

        <label>Location</label>
        <input type="text" name="location" id="location" placeholder="Enter event location" required>

        <label>Event Image</label>
        <input type="file" name="image" id="image" accept="image/*" required>

        <button type="submit">🎉 Add Event</button>
    </form>
    
    <div class="nav-buttons">
        <a href="view.php" class="nav-btn back-btn">← Back</a>
        <a href="view_event.php" class="nav-btn logout-btn">📅Check Event</a>
    </div>
</div>

<script>
function validateForm() {
    let event_id = document.getElementById("event_id").value.trim();
    let title = document.getElementById("title").value.trim();
    let description = document.getElementById("description").value.trim();
    let date = document.getElementById("event_date").value;
    let location = document.getElementById("location").value.trim();

    // Enhanced validation with better UX
    if (event_id.length < 3) {
        showAlert("Event ID must be at least 3 characters long.", "warning");
        return false;
    }
    if (title.length < 3) {
        showAlert("Title must be at least 3 characters long.", "warning");
        return false;
    }
    if (description.length < 10) {
        showAlert("Description must be at least 10 characters long.", "warning");
        return false;
    }
    if (!date) {
        showAlert("Please select a date.", "warning");
        return false;
    }
    if (location.length < 3) {
        showAlert("Location must be at least 3 characters long.", "warning");
        return false;
    }
    
    // Success feedback
    showAlert("Submitting event...", "success");
    return true;
}

function showAlert(message, type) {
    // Create custom alert with better styling
    const alertDiv = document.createElement('div');
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 12px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        animation: slideInRight 0.3s ease;
        max-width: 300px;
    `;
    
    if (type === 'warning') {
        alertDiv.style.background = 'linear-gradient(135deg, #f39c12 0%, #e67e22 100%)';
    } else {
        alertDiv.style.background = 'linear-gradient(135deg, #27ae60 0%, #2ecc71 100%)';
    }
    
    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Add floating animation to form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.event-form');
    let mouseX = 0;
    let mouseY = 0;
    
    document.addEventListener('mousemove', function(e) {
        mouseX = (e.clientX / window.innerWidth - 0.5) * 20;
        mouseY = (e.clientY / window.innerHeight - 0.5) * 20;
    });
    
    function animate() {
        form.style.transform = `translateX(${mouseX * 0.1}px) translateY(${mouseY * 0.1}px)`;
        requestAnimationFrame(animate);
    }
    animate();
});

// Add CSS for slideInRight animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);
</script>

</body>
</html>