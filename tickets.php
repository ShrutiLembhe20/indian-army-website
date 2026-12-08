<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['submit_ticket'])){
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $conn->query("INSERT INTO tickets(user_id, subject, message) VALUES('$user_id', '$subject', '$message')");
    $success = "Ticket submitted successfully!";
}

$tickets_res = $conn->query("SELECT * FROM tickets WHERE user_id='$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Care - Indian Army</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #6a0dad, #ffffff);
            color: #2c003e;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(106, 13, 173, 0.5);
        }
        h2, h3 {
            text-align: center;
            color: #4b0082;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }
        input[type="text"], textarea {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #6a0dad;
            font-size: 16px;
            width: 100%;
            resize: none;
        }
        input[type="submit"] {
            background-color: #6a0dad;
            color: white;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #4b0082;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #6a0dad;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #6a0dad;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f3e6ff;
        }
        p.success {
            text-align: center;
            color: green;
            font-weight: bold;
            margin: 15px 0;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6a0dad;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Customer Care Tickets</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <!-- Ticket Creation Form -->
    <form method="POST">
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Write your message here..." rows="5" required></textarea>
        <input type="submit" name="submit_ticket" value="Submit Ticket">
    </form>

    <!-- List of Tickets -->
    <h3>My Tickets</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Created At</th>
        </tr>
        <?php while($ticket = $tickets_res->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $ticket['ticket_id']; ?></td>
            <td><?php echo $ticket['subject']; ?></td>
            <td><?php echo $ticket['message']; ?></td>
            <td><?php echo $ticket['status']; ?></td>
            <td><?php echo $ticket['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
