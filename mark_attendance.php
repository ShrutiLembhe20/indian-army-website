<?php
session_start();
include 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date("Y-m-d");

// Handle Mark In
if(isset($_POST['mark_in'])){
    // Check if attendance already exists for today
    $check = $conn->query("SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
    if($check->num_rows == 0){
        $time_in = date("H:i:s");
        $conn->query("INSERT INTO attendance(user_id, date, mark_in) VALUES('$user_id', '$today', '$time_in')");
        $message = "Marked In at $time_in";
    } else {
        $message = "You have already marked attendance today!";
    }
}

// Handle Mark Out
if(isset($_POST['mark_out'])){
    $time_out = date("H:i:s");
    // Check if Mark In exists
    $check = $conn->query("SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
    if($check->num_rows > 0){
        $conn->query("UPDATE attendance SET mark_out='$time_out' WHERE user_id='$user_id' AND date='$today'");
        $message = "Marked Out at $time_out";
    } else {
        $message = "You must mark in first!";
    }
}

// Fetch today's attendance for display
$att_res = $conn->query("SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
$att = $att_res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance - Indian Army</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Mark Attendance</h2>

<?php if(isset($message)) echo "<p style='color:green'>$message</p>"; ?>

<!-- Attendance Form -->
<form method="POST">
    <input type="submit" name="mark_in" value="Mark In">
    <input type="submit" name="mark_out" value="Mark Out">
</form>

<!-- Display Today's Attendance -->
<h3>Today's Attendance (<?php echo $today; ?>)</h3>
<table border="1">
    <tr>
        <th>Mark In</th>
        <th>Mark Out</th>
    </tr>
    <tr>
        <td><?php echo $att['mark_in'] ?? "-"; ?></td>
        <td><?php echo $att['mark_out'] ?? "-"; ?></td>
    </tr>
</table>

<p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
