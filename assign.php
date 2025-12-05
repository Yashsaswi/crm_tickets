<?php
// Show errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session only once
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db.php'; // Ensure db.php does NOT call session_start()

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get ticket ID
if (!isset($_GET['id'])) {
    die("No ticket ID provided.");
}
$ticket_id = intval($_GET['id']);

// Fetch ticket
$result_ticket = mysqli_query($conn, "SELECT * FROM tickets WHERE id=$ticket_id");
if (!$result_ticket) {
    die("SQL error: " . mysqli_error($conn));
}
if (mysqli_num_rows($result_ticket) == 0) {
    die("Ticket not found.");
}
$ticket = mysqli_fetch_assoc($result_ticket);
$ticket_title = $ticket['title'] ?? $ticket['ticket_title'] ?? 'N/A';

// Fetch users
$result_users = mysqli_query($conn, "SELECT id, name FROM users");
if (!$result_users) {
    die("SQL error fetching users: " . mysqli_error($conn));
}

// Handle form submission
$msg = "";
if (isset($_POST['assign'])) {
    $assigned_to = intval($_POST['assigned_to']);
    if ($assigned_to > 0) {
        $update_sql = "UPDATE tickets SET assigned_to='$assigned_to', assigned_at=NOW() WHERE id='$ticket_id'";
        if (mysqli_query($conn, $update_sql)) {
            $msg = "Ticket assigned successfully!";
        } else {
            $msg = "Error assigning ticket: " . mysqli_error($conn);
        }
    } else {
        $msg = "Please select a user to assign.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Ticket | CRM</title>
    <style>
        body { font-family: Arial,sans-serif; background: linear-gradient(to right, rgb(90,64,118), rgb(26,38,60)); height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .container { background: #fff; color:#333; padding:40px 30px; border-radius:15px; box-shadow:0px 10px 25px rgba(0,0,0,0.2); width:400px; }
        h2 { text-align:center; color:#0073e6; margin-bottom:25px; }
        p.message { text-align:center; color:green; font-weight:bold; margin-bottom:15px; }
        label { display:block; margin-top:15px; color:#333; font-weight:bold; }
        input, select { width:100%; padding:12px; margin-top:5px; border:1px solid #ccc; border-radius:8px; outline:none; font-size:14px; color:#000; background-color:#fff; }
        input[disabled] { background-color:#f1f1f1; color:#555; }
        button { width:100%; padding:12px; margin-top:25px; background:rgb(15,30,56); color:#fff; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
        button:hover { background:rgb(143,106,184); }
        .back { text-align:center; margin-top:15px; }
        .back button { width:100%; padding:12px; background:rgb(15,30,56); color:#fff; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
        .back button:hover { background:rgb(143,106,184); }
    </style>
</head>
<body>

<div class="container">
    <h2>Assign Ticket</h2>

    <?php if($msg != ""): ?>
        <p class="message"><?php echo $msg; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Ticket ID</label>
        <input type="text" value="<?php echo htmlspecialchars($ticket['id']); ?>" disabled>

        <label>Ticket Title</label>
        <input type="text" value="<?php echo htmlspecialchars($ticket_title); ?>" disabled>

        <label>Assign To</label>
        <select name="assigned_to">
            <option value="">-- Select User --</option>
            <?php
            mysqli_data_seek($result_users, 0);
            while($user = mysqli_fetch_assoc($result_users)):
                $selected = (isset($ticket['assigned_to']) && $ticket['assigned_to'] == $user['id']) ? 'selected' : '';
            ?>
                <option value="<?php echo $user['id']; ?>" <?php echo $selected; ?>>
                    <?php echo htmlspecialchars($user['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" name="assign">Assign Ticket</button>
    </form>

    <div class="back">
        <button type="button" onclick="window.location.href='dashboard.php';">Back to Dashboard</button>
    </div>
</div>

</body>
</html>
