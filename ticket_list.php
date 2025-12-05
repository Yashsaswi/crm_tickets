<?php
session_start();
include 'db.php';

// Only logged-in users can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch tickets with creator and assigned user names
$sql = "SELECT 
            t.*, 
            u1.name AS creator_name, 
            u2.name AS assigned_name
        FROM tickets t
        LEFT JOIN users u1 ON t.created_by = u1.id
        LEFT JOIN users u2 ON t.assigned_to = u2.id
        ORDER BY t.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket List | CRM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(90, 64, 118), rgb(26, 38, 60));
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 1000px;
            margin: auto;
        }
        h2 { color: #333; text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        table th {
            background: rgb(15,30,56);
            color: white;
        }
        table tr:nth-child(even) { background: #f2f2f2; }
        a.action {
            margin-right: 10px;
            text-decoration: none;
            color: rgb(44,60,87);
            font-weight: bold;
        }
        a.action:hover { color: rgb(143,106,184); }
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
    <h2>Tickets List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Status</th>
            <th>Creator</th>
            <th>Assigned To</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td><?php echo isset($row['creator_name']) ? htmlspecialchars($row['creator_name']) : '-'; ?></td>
                    <td><?php echo isset($row['assigned_name']) ? htmlspecialchars($row['assigned_name']) : '-'; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a class="action" href="view_ticket.php?id=<?php echo $row['id']; ?>">View</a>
                        <a class="action" href="edit_ticket.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a class="action" href="assign.php?id=<?php echo $row['id']; ?>">Assign</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align:center;">No tickets found</td>
            </tr>
        <?php endif; ?>

    </table>

    <a href="dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>
