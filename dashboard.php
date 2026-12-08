<?php  
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$sql_user = "SELECT * FROM users WHERE id='$user_id'";
$result_user = $conn->query($sql_user);
$user = $result_user->fetch_assoc();

// Mark In / Mark Out
if(isset($_POST['mark_in'])){
    $today = date("Y-m-d");
    $time = date("H:i:s");
    $check = $conn->query("SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
    if($check->num_rows == 0){
        $conn->query("INSERT INTO attendance(user_id, date, mark_in) VALUES('$user_id','$today','$time')");
    }
}
if(isset($_POST['mark_out'])){
    $today = date("Y-m-d");
    $time = date("H:i:s");
    $conn->query("UPDATE attendance SET mark_out='$time' WHERE user_id='$user_id' AND date='$today'");
}

// Fetch attendance this month
$month = date("m");
$year = date("Y");
$att_sql = "SELECT * FROM attendance WHERE user_id='$user_id' AND MONTH(date)='$month' AND YEAR(date)='$year'";
$att_res = $conn->query($att_sql);

// Fetch duty schedule
$duty_sql = "SELECT * FROM duty_schedule WHERE user_id='$user_id' AND MONTH(duty_date)='$month' AND YEAR(duty_date)='$year'";
$duty_res = $conn->query($duty_sql);

// Birthday & Joining Anniversary Wishes
$today_md = date("m-d");
$dob_md = date("m-d", strtotime($user['dob']));
$join_md = date("m-d", strtotime($user['join_date']));
$birthday_msg = ($today_md == $dob_md) ? "🎉 Happy Birthday, ".$user['username']."!" : "";
$join_msg = ($today_md == $join_md) ? "🎉 Happy Joining Anniversary, ".$user['username']."!" : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Indian Army</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #eef2f3;
            color: #333;
        }
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 240px; height: 100%;
            background: linear-gradient(180deg, #1b5e20, #2e7d32);
            padding-top: 70px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }
        .sidebar a {
            display: block;
            padding: 14px 20px;
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            padding-left: 28px;
        }

        /* Top Navbar */
        header {
            position: fixed;
            top: 0; left: 240px; right: 0;
            height: 70px;
            background: #1b1b1b;
            color: #fff;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.4);
            z-index: 1000;
        }
        header h2 { margin: 0; font-size: 22px; letter-spacing: 1px; }

        .menu-dots {
            font-size: 28px;
            cursor: pointer;
        }
        .menu-content {
            display: none;
            position: absolute;
            top: 70px; right: 25px;
            background: #333;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .menu-content a {
            display: block;
            padding: 12px 16px;
            color: #fff;
            text-decoration: none;
        }
        .menu-content a:hover { background: #43a047; }

        /* Hero Section */
        .hero {
            margin-left: 240px;
            margin-top: 70px;
            height: 380px;
            background: url('images/smileing soldure.jpg') no-repeat center/cover;
            position: relative;
            display: flex; align-items: center; justify-content: center;
            text-align: center;
        }
        .hero button {
            padding: 16px 40px;
            font-size: 18px; font-weight: 600;
            border: none; border-radius: 8px;
            background: #43a047; color: #fff;
            cursor: pointer; transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .hero button:hover { background: #2e7d32; transform: scale(1.05); }

        /* Content */
        .content {
            margin-left: 240px;
            padding: 30px;
        }
        .welcome {
            font-size: 24px;
            text-align: center;
            font-weight: 600;
        }
        .message {
            text-align: center;
            font-size: 18px;
            margin: 15px auto;
            padding: 14px;
            border-radius: 8px;
            max-width: 650px;
            animation: fadeIn 1s ease-in-out;
        }
        .birthday { background: #2e7d32; color: #fff; }
        .join { background: #0288d1; color: #fff; }

        .card {
            background: #fff;
            padding: 22px;
            border-radius: 12px;
            margin: 25px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: 0.3s;
        }
        .card:hover { transform: translateY(-5px); }
        .card h3 {
            margin-top: 0;
            text-align: center;
            color: #1b5e20;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 15px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        table th {
            background: #f1f1f1;
            color: #333;
        }
        table tr:hover { background: #f9f9f9; }

        input[type=submit] {
            padding: 10px 20px;
            margin: 8px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            background: #43a047; color: #fff;
            transition: 0.3s;
        }
        input[type=submit]:hover { background: #2e7d32; }

        @keyframes fadeIn {
            from {opacity: 0;} to {opacity: 1;}
        }

        /* Feedback section styling */
        .feedback-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 25px;
            margin-top: 40px;
        }
        .feedback-card h3 {
            text-align: center;
            color: #1b5e20;
            margin-bottom: 20px;
        }
        .feedback-card input, .feedback-card textarea, .feedback-card select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }
        .feedback-card button {
            background: #1b5e20;
            color: white;
            border: none;
            padding: 12px 20px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }
        .feedback-card button:hover {
            background: #2e7d32;
        }
    </style>
    <script>
        function toggleMenu(){
            var menu = document.getElementById("menu-content");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }
    </script>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <a href="TEST.html">🩺 Physical & Medical Test</a>
    <a href="shedule.html">📅 Schedule</a>
    <a href="smileing soldure.html">🎉 Wishes</a>
    <a href=letters_from_home.html>🪶letters</a>
    <a href="News.html">📰 News</a>
    <a href="tickets.php">🎫 Customer Care</a>         
    <a href="payslips.php">💰 Payslips</a>
    <a href="reminders.php">⏰ Reminders</a>
    <a href=flag_protocol.html>🏳️protocols</a>
    <a href="ai.php">🤖 AI Ask</a>
    <a href="FAQ.html">❓ FAQs</a>
</div>

<!-- Top Navbar -->
<header>
    <h2>🇮🇳 Indian Army Portal</h2>
    <div>
        <span class="menu-dots" onclick="toggleMenu()">⋮</span>
        <div id="menu-content" class="menu-content">
            <a href="profile.php">👤 Profile</a>
            <a href="ai.php">🤖 Ask AI</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</header>

<!-- Hero Section -->
<div class="hero">
    <button onclick="window.location.href='TEST.html'">PHYSICAL AND MEDICAL</button>
</div>

<!-- Content -->
<div class="content">
    <div class="welcome">Welcome, <b><?php echo $user['username']; ?></b> 👋</div>

    <?php if($birthday_msg) echo "<p class='message birthday'>$birthday_msg</p>"; ?>
    <?php if($join_msg) echo "<p class='message join'>$join_msg</p>"; ?>

    <div class="card">
        <h3>📅 Duty Schedule (<?php echo date("F Y"); ?>)</h3>
        <table>
            <tr><th>Date</th><th>Duty Details</th></tr>
            <?php while($duty = $duty_res->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $duty['duty_date']; ?></td>
                <td><?php echo $duty['duty_details']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="card">
        <h3>🗓️ Attendance (<?php echo date("F Y"); ?>)</h3>
        <table>
            <tr><th>Date</th><th>Mark In</th><th>Mark Out</th></tr>
            <?php while($att = $att_res->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $att['date']; ?></td>
                <td><?php echo $att['mark_in'] ? $att['mark_in'] : "-"; ?></td>
                <td><?php echo $att['mark_out'] ? $att['mark_out'] : "-"; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <!-- ✅ FEEDBACK SECTION ADDED BELOW -->
    <div class="feedback-card">
        <h3>💬 Feedback Form indian Heart</h3>
        <form action="save_feedback.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="Soldier">Soldier</option>
                <option value="Officer">Officer</option>
                <option value="Family Member">Family Member</option>
                <option value="Visitor">Visitor</option>
            </select>
            <textarea name="message" placeholder="Enter your feedback..." rows="5" required></textarea>
            <select name="rating" required>
                <option value="">Rating</option>
                <option value="⭐">⭐</option>
                <option value="⭐⭐">⭐⭐</option>
                <option value="⭐⭐⭐">⭐⭐⭐</option>
                <option value="⭐⭐⭐⭐">⭐⭐⭐⭐</option>
                <option value="⭐⭐⭐⭐⭐">⭐⭐⭐⭐⭐</option>
            </select>
            <button type="submit">Submit Feedback</button>
        </form>
    </div>

</div>

</body>
</html>
