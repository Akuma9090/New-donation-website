<?php
// Include database connection
include('db.php');

// Admin credentials
$username = 'admin';
$password = 'admin123'; // The plain text password

// Hash the password using password_hash()
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert the admin username and hashed password into the database
$sql = "INSERT INTO admin_users (username, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hashedPassword);

// Execute the query and check if successful
if ($stmt->execute()) {
    echo "Admin user created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
