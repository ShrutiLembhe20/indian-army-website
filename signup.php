<?php
session_start();
include 'config.php';

if(isset($_POST['signup'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $phone = $_POST['phone'];
    $aadhar = $_POST['aadhar'];
    $pan = $_POST['pan'];
    $address = $_POST['address'];
    $blood_group = $_POST['blood_group'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $org_relationship = $_POST['org_relationship'];
    $join_date = $_POST['join_date'];
    $org_unit = $_POST['org_unit'];
    
    // Check if username exists
    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($check->num_rows > 0){
        $error = "Username already exists!";
    } else {
        $conn->query("INSERT INTO users(username, password, phone, aadhar, pan, address, blood_group, dob, gender, org_relationship, join_date, org_unit) 
        VALUES('$username', '$password', '$phone', '$aadhar', '$pan', '$address', '$blood_group', '$dob', '$gender', '$org_relationship', '$join_date', '$org_unit')");
        $success = "Signup successful! You can now <a href='index.php'>login</a>.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup - Indian Army</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Signup</h2>

<?php 
if(isset($error)) echo "<p style='color:red'>$error</p>";
if(isset($success)) echo "<p style='color:green'>$success</p>";
?>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Aadhar: <input type="text" name="aadhar"><br><br>
    PAN: <input type="text" name="pan"><br><br>
    Address: <textarea name="address"></textarea><br><br>
    Blood Group: <input type="text" name="blood_group"><br><br>
    Date of Birth: <input type="date" name="dob"><br><br>
    Gender:
    <select name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select><br><br>
    Organisation Relationship: <input type="text" name="org_relationship"><br><br>
    Join Date: <input type="date" name="join_date"><br><br>
    Organisation Unit: <input type="text" name="org_unit"><br><br>
    
    <input type="submit" name="signup" value="Signup">
</form>

<p>Already have an account? <a href="index.php">Login here</a></p>
</body>
</html>
