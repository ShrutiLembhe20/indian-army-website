<?php
session_start();
include 'config.php';

if(isset($_POST['signIn'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $login_error = "Invalid password!";
        }
    } else {
        $login_error = "User not found!";
    }
}

if(isset($_POST['signUp'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $blood_group = $_POST['blood_group'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $org_relationship = $_POST['org_relationship'];
    $join_date = $_POST['join_date'];

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($check->num_rows > 0){
        $signup_error = "Username already exists!";
    } else {
        $conn->query("INSERT INTO users(username, password, phone, blood_group, dob, gender, org_relationship, join_date)
        VALUES('$username','$password','$phone','$blood_group','$dob','$gender','$org_relationship','$join_date')");
        $signup_success = "Signup successful! You can now login.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Army - Login / Signup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Sign In / Login Form -->
<div class="container" id="signIn">
    <h1 class="form-title">Sign In</h1>
    <?php if(isset($login_error)) echo "<p style='color:red;text-align:center;'>$login_error</p>"; ?>
    <form method="POST">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <input type="submit" name="signIn" class="btn" value="Sign In">
    </form>
    <p class="or">----------or----------</p>
    <div class="links">
        <p>Don't have an account yet?</p>
        <button onclick="showSignup()">Sign Up</button>
    </div>
</div>

<!-- Sign Up / Register Form -->
<div class="container" id="signup" style="display:none;">
    <h1 class="form-title">Sign Up</h1>
    <?php 
        if(isset($signup_error)) echo "<p style='color:red;text-align:center;'>$signup_error</p>"; 
        if(isset($signup_success)) echo "<p style='color:green;text-align:center;'>$signup_success</p>"; 
    ?>
    <form method="POST">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input type="text" name="phone" placeholder="Phone">
        </div>
        <div class="input-group">
            <i class="fas fa-tint"></i>
            <input type="text" name="blood_group" placeholder="Blood Group">
        </div>
        <div class="input-group">
            <i class="fas fa-calendar"></i>
            <input type="date" name="dob" placeholder="Date of Birth">
        </div>
        <div class="input-group">
            <select name="gender">
                <option value="" disabled selected>Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="input-group">
            <i class="fas fa-users"></i>
            <input type="text" name="org_relationship" placeholder="Organisation Relationship">
        </div>
        <div class="input-group">
            <i class="fas fa-calendar-alt"></i>
            <input type= "date" name="join_date" placeholder="Join Date">
        </div>
        <input type="submit" name="signUp" class="btn" value="Sign Up">
    </form>
    <p class="or">----------or----------</p>
    <div class="links">
        <p>Already have an account?</p>
        <button onclick="showSignin()">Sign In</button>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
function showSignup() {
    document.getElementById('signup').style.display = 'block';
    document.getElementById('signIn').style.display = 'none';
}
function showSignin() {
    document.getElementById('signup').style.display = 'none';
    document.getElementById('signIn').style.display = 'block';
}
</script>

</body>
</html>
