<?php
session_start();
include 'db.php';

// Only authors can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'author') {
    header("Location: /crm_ticket/login.php");
    exit();
}

$msg = "";

if (isset($_POST['create_ticket'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $created_by = $_SESSION['user_id'];

    $query = "INSERT INTO tickets (title, description, status, created_by) 
              VALUES ('$title', '$description', '$status', '$created_by')";

    if (mysqli_query($conn, $query)) {
        $msg = "Ticket created successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket | CRM Ticket</title>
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
        h2 { color: #333; }
        p.message { color: green; font-weight: bold; }
        label { display: block; margin-top: 15px; color: #555; font-weight: bold; }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: rgb(15,30,56);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: rgb(143,106,184); }
        a.back { display: block; margin-top: 20px; color: #555; text-decoration: none; font-weight: bold; }
        a.back:hover { color: rgb(143,106,184); }
    </style>
</head>
<body>

<div class="container">
    <h2>Create Ticket</h2>
    <p class="message"><?php echo $msg; ?></p>

    <form method="POST">
        <label>Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" rows="5" required></textarea>

        <label>Status</label>
        <select name="status" required>
            <option value="pending">Pending</option>
            <option value="inprogress">In Progress</option>
            <option value="completed">Completed</option>
            <option value="onhold">On Hold</option>
        </select>

        <button type="submit" name="create_ticket">Create Ticket</button>
    </form>

    <a href="/crm_ticket/dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>
