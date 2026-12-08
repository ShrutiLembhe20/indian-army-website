<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$upload_dir = "uploads/";

if(isset($_POST['upload'])){
    $month = $_POST['month'];
    $year = $_POST['year'];
    $file_name = $_FILES['payslip']['name'];
    $file_tmp = $_FILES['payslip']['tmp_name'];
    
    $target_file = $upload_dir . basename($file_name);
    if(move_uploaded_file($file_tmp, $target_file)){
        $conn->query("INSERT INTO payslips(user_id, file_path, month, year) VALUES('$user_id', '$target_file', '$month', '$year')");
        $success = "Payslip uploaded successfully!";
    } else {
        $error = "Failed to upload file!";
    }
}

$payslips_res = $conn->query("SELECT * FROM payslips WHERE user_id='$user_id' ORDER BY year DESC, month DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payslips - Indian Army</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #FFA500, #ffffff);
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 165, 0, 0.5);
        }
        h2, h3 {
            text-align: center;
            color: #FF8C00;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }
        input[type="text"], input[type="number"], input[type="file"] {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #FFA500;
            font-size: 16px;
            width: 100%;
        }
        input[type="submit"] {
            background-color: #FFA500;
            color: white;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #FF8C00;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #FFA500;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #FFA500;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #fff3e0;
        }
        p.success {
            text-align: center;
            color: green;
            font-weight: bold;
            margin: 15px 0;
        }
        p.error {
            text-align: center;
            color: red;
            font-weight: bold;
            margin: 15px 0;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #FF8C00;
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
    <h2>Payslips</h2>

    <?php 
    if(isset($success)) echo "<p class='success'>$success</p>"; 
    if(isset($error)) echo "<p class='error'>$error</p>";
    ?>

    <!-- Upload Payslip Form -->
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="month" placeholder="Month" required>
        <input type="number" name="year" placeholder="Year" required>
        <input type="file" name="payslip" required>
        <input type="submit" name="upload" value="Upload">
    </form>

    <!-- List of Payslips -->
    <h3>My Payslips</h3>
    <table>
        <tr>
            <th>Month</th>
            <th>Year</th>
            <th>File</th>
        </tr>
        <?php while($p = $payslips_res->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $p['month']; ?></td>
            <td><?php echo $p['year']; ?></td>
            <td><a href="<?php echo $p['file_path']; ?>" download>Download</a></td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
