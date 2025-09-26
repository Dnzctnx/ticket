<?php
// submit_ticket.php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $issue = $_POST['issue'];
    $status = 'Pending';

    $stmt = $conn->prepare("INSERT INTO tickets (name, email, issue, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $issue, $status);
    $stmt->execute();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Ticket Submitted</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .confirmation-box {
                background: white;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                max-width: 450px;
                text-align: center;
            }

            .confirmation-box h2 {
                color: #22c55e;
                margin-bottom: 20px;
            }

            .confirmation-box p {
                font-size: 16px;
                margin-bottom: 30px;
            }

            .confirmation-box a {
                background-color: #007bff;
                color: white;
                text-decoration: none;
                padding: 12px 20px;
                border-radius: 8px;
                transition: background-color 0.3s ease;
            }

            .confirmation-box a:hover {
                background-color: #0056b3;
            }

            body {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
                margin: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
        </style>
    </head>
    <body>
        <div class="confirmation-box">
            <h2>✅ Ticket Submitted!</h2>
            <p>Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>. We received your issue and will review it shortly.</p>
            <a href="index.html">← Back to Home</a>
        </div>
    </body>
    </html>
    <?php
}
?>
