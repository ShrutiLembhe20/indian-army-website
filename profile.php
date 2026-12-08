<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle profile update
if(isset($_POST['update_profile'])){
    $phone = $_POST['phone'];
    $blood_group = $_POST['blood_group'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $org_relationship = $_POST['org_relationship'];
    

    // Handle profile picture upload
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != ""){
        $img_name = time().'_'.$_FILES['profile_pic']['name'];
        $img_tmp = $_FILES['profile_pic']['tmp_name'];
        $upload_dir = "uploads/";
        move_uploaded_file($img_tmp, $upload_dir.$img_name);
        $conn->query("UPDATE users SET profile_pic='$img_name' WHERE id='$user_id'");
    }
    
    $conn->query("UPDATE users SET 
        phone='$phone',
        blood_group='$blood_group',
        dob='$dob',
        gender='$gender',
        org_relationship='$org_relationship',
        WHERE id='$user_id'");
    
    $success = "Profile updated successfully!";
}

// Fetch user data
$user_res = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $user_res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - Indian Army</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f4f8;
            color: #002147; /* Navy blue text */
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #001f3f; /* Darker navy */
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input[type="text"], input[type="date"], select, textarea {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #001f3f;
            font-size: 16px;
            width: 100%;
        }
        input[type="submit"] {
            background-color: #001f3f;
            color: white;
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #003366;
        }
        .profile-pic {
            display: block;
            margin: 0 auto 20px auto;
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #001f3f;
        }
        p.success {
            text-align: center;
            color: green;
            font-weight: bold;
        }
        a.back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #001f3f;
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
    <h2>My Profile</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <?php if(!empty($user['profile_pic'])){ ?>
        <img class="profile-pic" src="uploads/<?php echo $user['profile_pic']; ?>" alt="Profile Picture">
    <?php } else { ?>
        <img class="profile-pic" src="uploads/default.png" alt="Profile Picture">
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Profile Picture:</label>
        <input type="file" name="profile_pic">

        Username: <b><?php echo $user['username']; ?></b>

        Phone: <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>

        Blood Group: <input type="text" name="blood_group" value="<?php echo $user['blood_group']; ?>">

        Date of Birth: <input type="date" name="dob" value="<?php echo $user['dob']; ?>">

        Gender: 
        <select name="gender">
            <option value="Male" <?php if($user['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($user['gender']=='Female') echo 'selected'; ?>>Female</option>
            <option value="Other" <?php if($user['gender']=='Other') echo 'selected'; ?>>Other</option>
        </select>

        Organisation Relationship: <input type="text" name="org_relationship" value="<?php echo $user['org_relationship']; ?>">


        Join Date: <b><?php echo $user['join_date']; ?></b>

        <input type="submit" name="update_profile" value="Update Profile">
    </form>

    <a class="back-link" href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
