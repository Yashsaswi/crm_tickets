<?php
session_start();
include 'db.php';

// Only users can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: /crm_ticket/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all tickets assigned to this user
$result = mysqli_query($conn, "
    SELECT t.*, u.name AS author_name
    FROM tickets t
    LEFT JOIN users u ON t.created_by = u.id
    WHERE t.assigned_to = $user_id
    ORDER BY t.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Assigned Tickets | CRM Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(90, 64, 118), rgb(26, 38, 60));
            min-height: 100vh;
            padding: 30px;
            margin: 0;
        }
        h2 { color: #fff; text-align: center; margin-bottom: 20px; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background: linear-gradient(to right, rgb(90, 64, 118), rgb(143,106,184));
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        a.view-btn {
            background: green;
            color: white;
            padding: 5px 8px;
            border-radius: 5px;
            text-decoration: none;
        }
        a.view-btn:hover { background: darkgreen; }
        a.back {
            display: inline-block;
            margin-top: 20px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
        a.back:hover { color: #ddd; }
    </style>
</head>
<body>

<h2>My Assigned Tickets</h2>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Author</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($ticket = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                <td><?php echo htmlspecialchars(ucfirst($ticket['status'])); ?></td>
                <td><?php echo htmlspecialchars($ticket['author_name']); ?></td>
                <td><?php echo $ticket['created_at']; ?></td>
                <td>
                    <a href="/crm_ticket/view_ticket.php?id=<?php echo $ticket['id']; ?>" class="view-btn">View</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center;">No tickets assigned to you.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<a href="/crm_ticket/dashboard.php" class="back">⬅ Back to Dashboard</a>

</body>
</html>
