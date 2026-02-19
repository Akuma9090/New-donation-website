<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form input values
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    // Simulate saving the message to a database or sending an email
    // In a real scenario, this is where you'd integrate email or database functionality

    // Display a professional confirmation message
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Message Sent - DonateNow</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
        <style>
            body {
                font-family: "Poppins", sans-serif;
                background-color: #f7f9fc;
                color: #333;
                margin: 0;
                padding: 0;
            }
            .confirmation-container {
                padding: 50px;
                max-width: 900px;
                margin: 100px auto;
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                text-align: center;
            }
            .confirmation-container h2 {
                font-size: 36px;
                margin-bottom: 20px;
                color: #009688;
            }
            .confirmation-container p {
                font-size: 18px;
                margin: 10px 0;
                color: #555;
            }
            .cta-button {
                background-color: #ff7043;
                color: white;
                padding: 15px 30px;
                font-size: 18px;
                border-radius: 5px;
                text-decoration: none;
                margin-top: 30px;
                display: inline-block;
                transition: background-color 0.3s ease;
            }
            .cta-button:hover {
                background-color: #ff5722;
            }
            footer {
                background-color: #222;
                color: white;
                padding: 20px;
                text-align: center;
                margin-top: 50px;
            }
            footer a {
                color: white;
                text-decoration: none;
            }
            footer a:hover {
                color: #ff7043;
            }
        </style>
    </head>
    <body>

        <div class="confirmation-container">
            <h2>Thank You for Reaching Out, ' . $name . '!</h2>
            <p>We have received your message and will get back to you as soon as possible.</p>
            <p><strong>Email:</strong> ' . $email . '</p>
            <p><strong>Your Message:</strong> ' . nl2br($message) . '</p>
            
            <a href="contact.html" class="cta-button">Return to Contact Page</a>
        </div>

        <footer>
            <p>&copy; 2026 DonateNow. All rights reserved. | <a href="privacy-policy.html">Privacy Policy</a></p>
        </footer>

    </body>
    </html>';
}
else {
    // If the form wasn't submitted properly, redirect back to the contact page
    header("Location: contact.html");
    exit();
}
?>
