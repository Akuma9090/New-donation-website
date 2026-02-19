<?php
session_start();

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Include database connection
    include('includes/db.php'); // make sure this connects to your donate_now DB

    // Get form data safely
    $donationType    = htmlspecialchars($_POST['donation_type'] ?? '');
    $amount          = htmlspecialchars($_POST['amount'] ?? 0);
    $message         = htmlspecialchars($_POST['message'] ?? '');
    $item_name       = htmlspecialchars($_POST['item_name'] ?? '');
    $item_description= htmlspecialchars($_POST['item_description'] ?? '');
    
    // Logged-in user
    $user_id = $_SESSION['user_id'] ?? NULL;

    // Decide which fields to insert based on donation type
    if ($donationType === 'money') {
        $stmt = $conn->prepare("INSERT INTO donations (user_id, amount, donation_type, message, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("idss", $user_id, $amount, $donationType, $message);
    } elseif ($donationType === 'items') {
        $stmt = $conn->prepare("INSERT INTO donations (user_id, donation_type, item_name, item_description, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("issss", $user_id, $donationType, $item_name, $item_description, $message);
    } else {
        // Volunteer or other type
        $stmt = $conn->prepare("INSERT INTO donations (user_id, donation_type, message, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("iss", $user_id, $donationType, $message);
    }

    // Execute the statement
    if ($stmt->execute()) {
        // Success: show confirmation page
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Donation Confirmation - DonateNow</title>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
            <link rel="stylesheet" href="style.css">
            <style>
                body { font-family: Poppins, sans-serif; background:#f7f9fc; text-align:center; padding:50px; }
                .confirmation { max-width:700px; margin:0 auto; background:white; padding:40px; border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
                h2 { color:#009688; margin-bottom:20px; }
                .summary { background:#f1f8f6; padding:20px; border-radius:10px; margin-top:20px; }
                .cta-button { display:inline-block; margin-top:20px; padding:15px 30px; background:#ff7043; color:white; border-radius:5px; text-decoration:none; }
                .cta-button:hover { background:#ff5722; }
            </style>
        </head>
        <body>
            <div class="confirmation">
                <h2>Thank You for Your Donation!</h2>
                <p>Your contribution makes a difference.</p>
                <div class="summary">
                    <h3>Donation Details</h3>
                    <p><strong>Type:</strong> '.ucfirst($donationType).'</p>';

        if ($donationType === 'money') {
            echo '<p><strong>Amount:</strong> $'.number_format($amount,2).'</p>';
        } elseif ($donationType === 'items') {
            echo '<p><strong>Item Name:</strong> '.$item_name.'</p>';
            echo '<p><strong>Description:</strong> '.$item_description.'</p>';
        }

        echo '<p><strong>Message:</strong> '.($message ? $message : 'No message').'</p>
                <p><strong>Status:</strong> Pending</p> <!-- Show pending status to user --></div>
                <a href="index.html" class="cta-button">Return to Home</a>
            </div>
        </body>
        </html>';
    } else {
        echo "Error saving donation: ".$stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    // If someone visits this page directly
    header("Location: donate.html");
    exit();
}
?>
