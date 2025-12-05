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
if($ticket_id <= 0){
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Ticket | CRM Ticket</title>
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
        p { margin: 10px 0; color: #555; }
        .label { font-weight: bold; color: #333; }
        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            font-weight: bold;
            color: #555;
        }
        a.back:hover { color: rgb(143,106,184); }
        .file-link {
            margin-top: 10px;
            display: block;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>View Ticket</h2>

    <p><span class="label">Ticket Name:</span> <?php echo htmlspecialchars($row['title']); ?></p>
    <p><span class="label">Description:</span> <?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
    <p><span class="label">Status:</span> <?php echo ucfirst($row['status']); ?></p>
    <p><span class="label">Created By:</span> <?php echo isset($row['creator_name']) ? htmlspecialchars($row['creator_name']) : '-'; ?></p>
    <p><span class="label">Assigned To:</span> <?php echo isset($row['assigned_name']) ? htmlspecialchars($row['assigned_name']) : 'Not Assigned'; ?></p>
    <p><span class="label">Created At:</span> <?php echo $row['created_at']; ?></p>

    <?php if(!empty($row['file'])): ?>
        <p><span class="label">Attachment:</span> 
            <a class="file-link" href="uploads/<?php echo htmlspecialchars($row['file']); ?>" target="_blank">
                View / Download
            </a>
        </p>
    <?php endif; ?>

    <a href="ticket_list.php" class="back">⬅ Back to Tickets</a>
</div>

</body>
</html>
