<?php
// Start the session to track if the admin is logged in
session_start();

// Include the database connection
include("includes/db.php");


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the submitted credentials
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the username exists in the database
    $sql = "SELECT * FROM admin_users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user exists, verify the password
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        // Check if the entered password matches the hashed password
        if (password_verify($password, $admin['password'])) {
            // Password matches, start the session and redirect to the dashboard
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['username'] = $username;
            header("Location: admin_dashboard.php");
            exit();
        }
    }
    // Invalid credentials
    header("Location: login.html?error=Invalid username or password");
    exit();
}
?>
