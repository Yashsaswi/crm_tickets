<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /crm_ticket/login.php");
    exit();
}

$name = $_SESSION['name'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | CRM Ticket</title>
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
            width: 450px;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        p.role {
            font-weight: bold;
            color: #555;
        }
        a.button {
            display: block;
            text-decoration: none;
            background: rgb(15,30,56);
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 16px;
            transition: 0.3s;
        }
        a.button:hover {
            background: rgb(143,106,184);
        }
        a.logout {
            color: red;
            font-weight: bold;
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h2>
    <p class="role">Your role: <?php echo htmlspecialchars(ucfirst($role)); ?></p>
    <hr>

    <?php if ($role == "author") { ?>
        <a href="/crm_ticket/create_ticket.php" class="button">➕ Create Ticket</a>
        <a href="/crm_ticket/ticket_list.php" class="button">📋 View All My Tickets</a>
    <?php } ?>

    <?php if ($role == "user") { ?>
        <a href="/crm_ticket/assigned_tickets.php" class="button">📌 View My Assigned Tickets</a>
    <?php } ?>

    <a href="/crm_ticket/logout.php" class="logout">🚪 Logout</a>
</div>

</body>
</html>
