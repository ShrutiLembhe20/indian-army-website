<?php
session_start();
include 'config.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Optional: Add duty (Admin only)
if(isset($_POST['add_duty'])){
    $duty_date = $_POST['duty_date'];
    $duty_details = $_POST['duty_details'];
    $conn->query("INSERT INTO duty_schedule(user_id, duty_date, duty_details) VALUES('$user_id', '$duty_date', '$duty_details')");
    $success = "Duty added successfully!";
}

// Fetch duty schedule (all upcoming duties)
$duty_res = $conn->query("SELECT * FROM duty_schedule WHERE user_id='$user_id' ORDER BY duty_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Duty Schedule - Indian Army</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Duty Schedule</h2>

<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>

<!-- Add Duty Form -->
<form method="POST">
    Date: <input type="date" name="duty_date" required><br><br>
    Duty Details: <input type="text" name="duty_details" placeholder="Enter duty details" required><br><br>
    <input type="submit" name="add_duty" value="Add Duty">
</form>

<!-- Duty Schedule Table -->
<h3>My Duty Schedule</h3>
<table border="1">
    <tr>
        <th>Date</th>
        <th>Details</th>
    </tr>
    <?php while($duty = $duty_res->fetch_assoc()){ ?>
    <tr>
        <td><?php echo $duty['duty_date']; ?></td>
        <td><?php echo $duty['duty_details']; ?></td>
    </tr>
    <?php } ?>
</table>

<p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
