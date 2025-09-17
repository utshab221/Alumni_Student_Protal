<?php
// Include database connection
include 'db.php';

// SQL to create 'user' table
$userTableSql = "
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    degree VARCHAR(100),
    department VARCHAR(100),
    graduation_year YEAR
) ENGINE=InnoDB;
";

// SQL to create 'user_phone_number' table for multi-value phone numbers
$phoneTableSql = "
CREATE TABLE IF NOT EXISTS user_phone_number (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB;
";
$studentTableSql = "
CREATE TABLE IF NOT EXISTS student (
id INT AUTO_INCREMENT,
    student_id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    admission_year YEAR NOT NULL,
    current_semester INT NOT NULL,
    division VARCHAR(10),
    UNIQUE KEY unique_auto_id (id)
) ENGINE=InnoDB;
";
$phone2TableSql = "
CREATE TABLE IF NOT EXISTS student_phone_number (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES student(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;
 ";
// Execute queries
if ($conn->query($userTableSql) === TRUE && $conn->query($phoneTableSql) === TRUE) {
    echo "Tables created successfully.";
} else {
    echo "Error creating tables: " . $conn->error;
}
if ($conn->query($studentTableSql) === TRUE && $conn->query($phone2TableSql) === TRUE) {
    echo "Tables created successfully.";
} else {
    echo "Error creating tables: " . $conn->error;
}
$conn->close();
?>