<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add_reminder'])){
    $text = $_POST['reminder_text'];
    $conn->query("INSERT INTO reminders(user_id, reminder_text) VALUES('$user_id', '$text')");
}

if(isset($_GET['toggle'])){
    $id = $_GET['toggle'];
    $rem = $conn->query("SELECT status FROM reminders WHERE id='$id'")->fetch_assoc();
    $new_status = ($rem['status'] == 'Pending') ? 'Done' : 'Pending';
    $conn->query("UPDATE reminders SET status='$new_status' WHERE id='$id'");
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM reminders WHERE id='$id'");
}

$reminders_res = $conn->query("SELECT * FROM reminders WHERE user_id='$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reminders - Indian Army</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f0f0;
        }
        .container {
            display: flex;
            min-height: 100vh;
        }
        .left-side {
            flex: 1;
            background: url(images/army.jpg) no-repeat center center;
            background-size: cover;
        }
        .right-side {
            flex: 1;
            padding: 40px;
            background-color: #ffffff;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #FF8C00;
        }
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #FF8C00;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #FF8C00;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #e67600;
        }
        .reminder-card {
            background-color: #fff7e6;
            border-left: 5px solid #FF8C00;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .reminder-text {
            font-size: 16px;
        }
        .reminder-actions a {
            margin-left: 10px;
            color: #FF8C00;
            text-decoration: none;
            font-weight: bold;
        }
        .reminder-actions a:hover {
            text-decoration: underline;
        }
        a.back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #FF8C00;
            font-weight: bold;
            text-decoration: none;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="left-side"></div>
    <div class="right-side">
        <h2>My Reminders</h2>

        <!-- Add Reminder -->
        <form method="POST">
            <input type="text" name="reminder_text" placeholder="Add a new reminder" required>
            <input type="submit" name="add_reminder" value="Add">
        </form>

        <!-- List Reminders -->
        <?php while($r = $reminders_res->fetch_assoc()){ ?>
        <div class="reminder-card">
            <div class="reminder-text">
                <?php echo $r['reminder_text']; ?> <strong>(<?php echo $r['status']; ?>)</strong>
            </div>
            <div class="reminder-actions">
                <a href="?toggle=<?php echo $r['id']; ?>">Toggle</a> 
                <a href="?delete=<?php echo $r['id']; ?>" onclick="return confirm('Delete this reminder?')">Delete</a>
            </div>
        </div>
        <?php } ?>

        <a class="back-link" href="dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
