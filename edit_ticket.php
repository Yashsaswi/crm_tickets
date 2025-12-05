<?php
session_start();
include 'db.php';

// Only logged-in users can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get ticket ID from GET safely
$ticket_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($ticket_id <= 0) {
    echo "Invalid ticket ID.";
    exit();
}

// Fetch ticket with creator and assigned user
$sql = "SELECT 
            t.*, 
            u1.name AS creator_name, 
            u2.name AS assigned_name
        FROM tickets t
        LEFT JOIN users u1 ON t.created_by = u1.id
        LEFT JOIN users u2 ON t.assigned_to = u2.id
        WHERE t.id = $ticket_id";

$result = mysqli_query($conn, $sql);

if($result && mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
} else {
    echo "Ticket not found!";
    exit();
}

$msg = "";

// Handle form submission
if(isset($_POST['update_ticket'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $update_sql = "UPDATE tickets 
                   SET title='$title', description='$description', status='$status', updated_at=NOW() 
                   WHERE id=$ticket_id";

    if(mysqli_query($conn, $update_sql)){
        $msg = "Ticket updated successfully!";
        // Refresh data
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
    } else {
        $msg = "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Ticket | CRM Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(90, 64, 118), rgb(26, 38, 60));
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 600px;
            margin: auto;
        }
        h2 { text-align: center; color: #333; }
        p.message { color: green; font-weight: bold; text-align: center; }
        label { display: block; margin-top: 15px; color: #555; font-weight: bold; }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }
        input[readonly] {
            background-color: #f2f2f2;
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
        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            font-weight: bold;
            color: #555;
        }
        a.back:hover { color: rgb(143,106,184); }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Ticket</h2>
    <p class="message"><?php echo $msg; ?></p>

    <form method="POST">
        <label>Created By:</label>
        <input type="text" value="<?php echo isset($row['creator_name']) ? htmlspecialchars($row['creator_name']) : '-'; ?>" readonly>

        <label>Assigned To:</label>
        <input type="text" value="<?php echo isset($row['assigned_name']) ? htmlspecialchars($row['assigned_name']) : 'Not Assigned'; ?>" readonly>

        <label>Ticket Name:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>

        <label>Description:</label>
        <textarea name="description" rows="5" required><?php echo htmlspecialchars($row['description']); ?></textarea>

        <label>Status:</label>
        <select name="status" required>
            <option value="pending" <?php if($row['status']=='pending') echo 'selected'; ?>>Pending</option>
            <option value="inprogress" <?php if($row['status']=='inprogress') echo 'selected'; ?>>In Progress</option>
            <option value="completed" <?php if($row['status']=='completed') echo 'selected'; ?>>Completed</option>
            <option value="onhold" <?php if($row['status']=='onhold') echo 'selected'; ?>>On Hold</option>
        </select>

        <button type="submit" name="update_ticket">Update Ticket</button>
    </form>

    <a href="ticket_list.php" class="back">⬅ Back to Tickets</a>
</div>

</body>
</html>
