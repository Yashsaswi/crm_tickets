<?php
session_start();

// If user is logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome | CRM Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(90, 64, 118), rgb(26, 38, 60));
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #555;
            font-size: 16px;
            margin-bottom: 25px;
        }
        a.btn {
            display: block;
            background: rgb(15, 30, 56);
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            transition: 0.3s;
        }
        a.btn:hover {
            background: rgb(143, 106, 184);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome to CRM Ticket System</h2>
    <p>Manage your tickets easily. Login or register to get started.</p>
    
    <a class="btn" href="login.php">Login</a>
    <a class="btn" href="registration.php">Register</a>
</div>

</body>
</html>
