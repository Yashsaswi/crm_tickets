<?php
// Show errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php'; // Database connection

$msg = "";

if (isset($_GET['msg']) && $_GET['msg'] == "registered") {
    $msg = "Registration successful — please login.";
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($query) == 1) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password']) || $password === $user['password']) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            // Optional: Rehash old plain passwords
            if (!password_verify($password, $user['password'])) {
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE users SET password='$new_hash' WHERE id=".$user['id']);
            }

            // Redirect to dashboard (absolute path)
            header("Location: /crm_ticket/dashboard.php");
            exit();
        } else {
            $msg = "Invalid email or password!";
        }
    } else {
        $msg = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | CRM Ticket</title>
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
        }
        h2 { text-align: center; color: #333; }
        p.message { text-align: center; color: red; font-weight: bold; }
        label { display: block; margin-top: 15px; color: #555; font-weight: bold; }
        input { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ccc; border-radius: 8px; outline: none; }
        button { width: 100%; padding: 12px; margin-top: 25px; background: rgb(15,30,56); color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        button:hover { background: rgb(143,106,184); }
        p.register-link { text-align: center; margin-top: 20px; color: #555; }
        p.register-link a { color: rgb(44,60,87); font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Login</h2>
    <p class="message"><?php echo $msg; ?></p>

    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <p class="register-link">Don't have an account? <a href="registration.php">Register here</a></p>
</div>

</body>
</html>
