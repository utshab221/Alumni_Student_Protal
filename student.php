<?php
include 'db.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone_numbers = array_filter($_POST['phone_numbers']); // Remove empty values
    $admission_year = mysqli_real_escape_string($conn, $_POST['admission_year']);
    $current_semester = mysqli_real_escape_string($conn, $_POST['current_semester']);
    $division = mysqli_real_escape_string($conn, $_POST['division']);
    
    // Validate required fields
    if (empty($student_id) || empty($name) || empty($phone_numbers) || 
        empty($admission_year) || empty($current_semester) || empty($division)) {
        $message = 'All fields are required!';
        $messageType = 'error';
    } else {
        // Start transaction
        mysqli_autocommit($conn, false);
        
        $success = true;
        
        // Insert into student table
        $sql = "INSERT INTO student (student_id, name, admission_year, current_semester, division) VALUES ('$student_id', '$name', '$admission_year', '$current_semester', '$division')";
        
        if (!mysqli_query($conn, $sql)) {
            $success = false;
            $message = 'Error inserting student: ' . mysqli_error($conn);
            $messageType = 'error';
        } else {
            // Insert phone numbers into student_phone table
            foreach ($phone_numbers as $phone) {
                $phone = mysqli_real_escape_string($conn, trim($phone));
                if (!empty($phone)) {
                    $phone_sql = "INSERT INTO student_phone_number (student_id, phone_number) VALUES ('$student_id', '$phone')";
                    if (!mysqli_query($conn, $phone_sql)) {
                        $success = false;
                        $message = 'Error inserting phone number: ' . mysqli_error($conn);
                        $messageType = 'error';
                        break;
                    }
                }
            }
        }
        
        if ($success) {
            // Commit transaction
            mysqli_commit($conn);
            $message = 'Student registered successfully!';
            $messageType = 'success';
            // Clear form data
            $_POST = array();
        } else {
            // Rollback transaction
            mysqli_rollback($conn);
        }
        
        // Restore autocommit
        mysqli_autocommit($conn, true);
    }
}

// Generate year options (current year to 10 years back)
$currentYear = date('Y');
$yearOptions = '';
for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
    $yearOptions .= "<option value='$year'>$year</option>";
}

// Division options
$divisions = [
    'DHAKA' => 'DHAKA',
    'CHATTOGRAM' => 'CHATTOGRAM', 
    'RAJSHAHI' => 'RAJSHAHI',
    'RANGPUR' => 'RANGPUR',
    'KHULNA' => 'KHULNA',
    'BARISHAL' => 'BARISHAL',
    'SYLHET' => 'SYLHET',
    'MYMENSINGH' => 'MYMENSINGH'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            backdrop-filter: blur(10px);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 1rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .phone-container {
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            padding: 20px;
            background: #f8f9fa;
        }

        .phone-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px;
        }

        .phone-group:last-child {
            margin-bottom: 0;
        }

        .phone-input {
            flex: 1;
            margin: 0 !important;
        }

        .btn-remove {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-remove:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .btn-add {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            margin-top: 10px;
        }

        .btn-add:hover {
            background: #229954;
            transform: scale(1.05);
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .message {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
        }

        .message.success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .message.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .required {
            color: #e74c3c;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .header h1 {
                font-size: 2rem;
            }

            .phone-group {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-remove {
                margin-top: 10px;
            }
        }

        .form-group input:invalid {
            border-color: #e74c3c;
        }

        .form-group input:valid {
            border-color: #27ae60;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container fade-in">
        <div class="header">
            <h1>Student Registration</h1>
            <p>Please fill in all the required information</p>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="registrationForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="student_id">Student ID <span class="required">*</span></label>
                    <input type="text" id="student_id" name="student_id" 
                           value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>" 
                           required>
                </div>
                <div class="form-group">
                    <label for="name">Full Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                           required>
                </div>
            </div>

            <div class="form-group">
                <label>Phone Numbers <span class="required">*</span></label>
                <div class="phone-container" id="phoneContainer">
                    <div class="phone-group">
                        <input type="tel" name="phone_numbers[]" class="phone-input" 
                               placeholder="Enter phone number" required>
                        <button type="button" class="btn-remove" onclick="removePhone(this)" style="display: none;">Remove</button>
                    </div>
                </div>
                <button type="button" class="btn-add" onclick="addPhone()">Add Another Phone</button>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="admission_year">Admission Year <span class="required">*</span></label>
                    <select id="admission_year" name="admission_year" required>
                        <option value="">Select Year</option>
                        <?php echo $yearOptions; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="current_semester">Current Semester <span class="required">*</span></label>
                    <select id="current_semester" name="current_semester" required>
                        <option value="">Select Semester</option>
                        <?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="division">Division <span class="required">*</span></label>
                <select id="division" name="division" required>
                    <option value="">Select Division</option>
                    <?php foreach($divisions as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">Register Student</button>
        </form>
    </div>

    <script>
        let phoneCount = 1;

        function addPhone() {
            if (phoneCount >= 5) {
                alert('Maximum 5 phone numbers allowed');
                return;
            }

            const phoneContainer = document.getElementById('phoneContainer');
            const newPhoneGroup = document.createElement('div');
            newPhoneGroup.className = 'phone-group fade-in';
            
            newPhoneGroup.innerHTML = `
                <input type="tel" name="phone_numbers[]" class="phone-input" 
                       placeholder="Enter phone number">
                <button type="button" class="btn-remove" onclick="removePhone(this)">Remove</button>
            `;
            
            phoneContainer.appendChild(newPhoneGroup);
            phoneCount++;
            
            updateRemoveButtons();
        }

        function removePhone(button) {
            const phoneGroup = button.parentElement;
            phoneGroup.style.animation = 'fadeOut 0.3s ease-out';
            
            setTimeout(() => {
                phoneGroup.remove();
                phoneCount--;
                updateRemoveButtons();
            }, 300);
        }

        function updateRemoveButtons() {
            const removeButtons = document.querySelectorAll('.btn-remove');
            removeButtons.forEach((btn, index) => {
                btn.style.display = phoneCount > 1 ? 'block' : 'none';
            });
        }

        // Add fade out animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                from { opacity: 1; transform: scale(1); }
                to { opacity: 0; transform: scale(0.9); }
            }
        `;
        document.head.appendChild(style);

        // Form validation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const phoneInputs = document.querySelectorAll('input[name="phone_numbers[]"]');
            let hasValidPhone = false;
            
            phoneInputs.forEach(input => {
                if (input.value.trim() !== '') {
                    hasValidPhone = true;
                }
            });
            
            if (!hasValidPhone) {
                e.preventDefault();
                alert('Please enter at least one phone number');
                return;
            }

            // Validate phone number format (basic validation)
            phoneInputs.forEach(input => {
                const phoneRegex = /^[0-9+\-\s()]+$/;
                if (input.value.trim() !== '' && !phoneRegex.test(input.value)) {
                    e.preventDefault();
                    alert('Please enter valid phone numbers');
                    input.focus();
                    return;
                }
            });
        });

        // Auto-format phone numbers
        document.addEventListener('input', function(e) {
            if (e.target.name === 'phone_numbers[]') {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 11) {
                    value = value.substring(0, 11);
                }
                e.target.value = value;
            }
        });

        // Initialize remove buttons visibility
        updateRemoveButtons();
    </script>
</body>
</html>