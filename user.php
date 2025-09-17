<?php 
include 'db.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name       = trim($_POST['first_name']);
    $last_name        = trim($_POST['last_name']);
    $email            = trim($_POST['email']);
    $degree           = trim($_POST['degree']);
    $department       = trim($_POST['department']);
    $graduation_year  = trim($_POST['graduation_year']);
    $phone_numbers    = $_POST['phone_number'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM user WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Already registered
        header("Location: user.php?error=exists");
        exit();
    } else {
        // Insert user
        $stmt = $conn->prepare("INSERT INTO user (first_name, last_name, email, degree, department, graduation_year) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $first_name, $last_name, $email, $degree, $department, $graduation_year);
        $stmt->execute();
        $user_id = $stmt->insert_id;
        $stmt->close();

        // Insert phone numbers
        $stmt = $conn->prepare("INSERT INTO user_phone_number (user_id, phone_number) VALUES (?, ?)");
        foreach ($phone_numbers as $phone) {
            if (!empty($phone)) {
                $stmt->bind_param("is", $user_id, $phone);
                $stmt->execute();
            }
        }
        $stmt->close();

        // Redirect to avoid resubmission on refresh
        header("Location: user.php?success=1");
        exit();
    }
    $check->close();
}

// Handle messages after redirect
if (isset($_GET['success'])) {
    $message = '<div class="success">Registration successful!</div>';
} elseif (isset($_GET['error']) && $_GET['error'] === 'exists') {
    $message = '<div class="error">This email has already registered.</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.05)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            z-index: -1;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2), 
                        0 0 0 1px rgba(255, 255, 255, 0.1);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
            position: relative;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
        }

        .form-content {
            padding: 40px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
            position: relative;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: #94a3b8;
            z-index: 2;
            transition: color 0.3s ease;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background: #f8fafc;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus, input[type="email"]:focus {
            border-color: #667eea;
            outline: none;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }

        input[type="text"]:focus + .input-icon,
        input[type="email"]:focus + .input-icon {
            color: #667eea;
        }

        .phone-group {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            align-items: stretch;
            animation: fadeInUp 0.3s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .phone-group input {
            flex: 1;
        }

        .add-phone, .remove-phone {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            border-radius: 12px;
            width: 45px;
            height: 45px;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .remove-phone {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            box-shadow: 0 4px 15px rgba(238, 90, 82, 0.4);
        }

        .add-phone:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .remove-phone:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(238, 90, 82, 0.6);
        }

        .add-phone:active, .remove-phone:active {
            transform: translateY(0);
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.6);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .success, .error {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
            animation: slideDown 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border: 1px solid #86efac;
        }

        .success::before {
            content: '✓';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            font-weight: bold;
        }

        .error {
            background: linear-gradient(135deg, #fecaca, #fca5a5);
            color: #991b1b;
            border: 1px solid #f87171;
        }

        .error::before {
            content: '⚠';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }

            .form-content {
                padding: 30px 25px;
            }

            h2 {
                font-size: 24px;
            }

            input[type="text"], input[type="email"] {
                padding: 12px 12px 12px 40px;
                font-size: 14px;
            }

            .phone-group {
                flex-direction: column;
                gap: 8px;
            }

            .add-phone, .remove-phone {
                width: 100%;
                height: 40px;
            }
        }

        /* Loading animation for submit button */
        .submit-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Input validation styles */
        .input-wrapper.error input {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .input-wrapper.success input {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        /* Home button styles */
        .home-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #6b73ff, #9c88ff);
            color: #fff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(107, 115, 255, 0.4);
            position: relative;
            overflow: hidden;
        }

        .home-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .home-btn:hover::before {
            left: 100%;
        }

        .home-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107, 115, 255, 0.6);
            text-decoration: none;
            color: #fff;
        }

        .home-btn:active {
            transform: translateY(0);
        }

        .home-btn i {
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-content">
        <?php if ($message) echo $message; ?>

        <h2><i class="fas fa-user-plus" style="margin-right: 10px; color: #667eea;"></i>User Registration</h2>
        <form method="post" id="registrationForm" autocomplete="off">
            <div class="form-group">
                <label for="first_name">First Name *</label>
                <div class="input-wrapper">
                    <input type="text" name="first_name" id="first_name" required>
                    <i class="fas fa-user input-icon"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <div class="input-wrapper">
                    <input type="text" name="last_name" id="last_name" required>
                    <i class="fas fa-user input-icon"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" required>
                    <i class="fas fa-envelope input-icon"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="degree">Degree *</label>
                <div class="input-wrapper">
                    <input type="text" name="degree" id="degree" required>
                    <i class="fas fa-graduation-cap input-icon"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="department">Department *</label>
                <div class="input-wrapper">
                    <input type="text" name="department" id="department" required>
                    <i class="fas fa-building input-icon"></i>
                </div>
            </div>
            <div class="form-group">
                <label for="graduation_year">Graduation Year *</label>
                <div class="input-wrapper">
                    <input type="text" name="graduation_year" id="graduation_year" required>
                    <i class="fas fa-calendar-alt input-icon"></i>
                </div>
            </div>
            <div class="form-group">
                <label>Phone Number(s) *</label>
                <div id="phoneNumbers">
                    <div class="phone-group">
                        <div class="input-wrapper" style="flex: 1;">
                            <input type="text" name="phone_number[]" required pattern="^[0-9+\-\s]{7,15}$" placeholder="Enter phone number">
                            <i class="fas fa-phone input-icon"></i>
                        </div>
                        <button type="button" class="add-phone" title="Add phone number">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <button type="submit" class="submit-btn">
                <span>Register Now</span>
            </button>
            <div style="text-align: center; margin-top: 20px;">
    <a href="home.php" class="home-btn">
        <i class="fas fa-home"></i>
        <span>Back to Home</span>
    </a>
</div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneNumbersDiv = document.getElementById('phoneNumbers');
    const form = document.getElementById('registrationForm');
    const submitBtn = document.querySelector('.submit-btn');
    
    // Enhanced phone number management
    phoneNumbersDiv.addEventListener('click', function(e) {
        if (e.target.closest('.add-phone')) {
            e.preventDefault();
            const phoneGroup = document.createElement('div');
            phoneGroup.className = 'phone-group';
            phoneGroup.innerHTML = `
                <div class="input-wrapper" style="flex: 1;">
                    <input type="text" name="phone_number[]" required pattern="^[0-9+\\-\\s]{7,15}$" placeholder="Enter phone number">
                    <i class="fas fa-phone input-icon"></i>
                </div>
                <button type="button" class="remove-phone" title="Remove phone number">
                    <i class="fas fa-minus"></i>
                </button>
            `;
            phoneNumbersDiv.appendChild(phoneGroup);
            
            // Add focus to new input
            setTimeout(() => {
                phoneGroup.querySelector('input').focus();
            }, 100);
            
        } else if (e.target.closest('.remove-phone')) {
            e.preventDefault();
            const phoneGroup = e.target.closest('.phone-group');
            phoneGroup.style.animation = 'fadeOut 0.3s ease-out';
            setTimeout(() => {
                phoneGroup.remove();
            }, 300);
        }
    });

    // Form validation and styling
    const inputs = document.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            const wrapper = this.closest('.input-wrapper');
            if (this.value.trim()) {
                wrapper.classList.remove('error');
                wrapper.classList.add('success');
            } else {
                wrapper.classList.remove('success');
                wrapper.classList.add('error');
            }
        });

        input.addEventListener('focus', function() {
            const wrapper = this.closest('.input-wrapper');
            wrapper.classList.remove('error', 'success');
        });
    });

    // Enhanced form submission
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        inputs.forEach(input => {
            const wrapper = input.closest('.input-wrapper');
            if (input.name === 'phone_number[]') {
                const phonePattern = /^01[0-9]{9}$/;
                if (!input.value.match(phonePattern)) {
                    wrapper.classList.add('error');
                    isValid = false;
                }
            } else if (!input.value.trim()) {
                wrapper.classList.add('error');
                isValid = false;
            }
        });

        if (isValid) {
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<span style="opacity: 0;">Register Now</span>';
        } else {
            e.preventDefault();
            // Smooth scroll to first error
            const firstError = document.querySelector('.input-wrapper.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.querySelector('input').focus();
            }
        }
    });

    // Add floating label effect
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value) {
                this.style.paddingLeft = '45px';
            }
        });
    });

    // Add fade out animation for removal
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(-20px);
            }
        }
    `;
    document.head.appendChild(style);
});
</script>
</body>
</html>