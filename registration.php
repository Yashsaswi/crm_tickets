<?php
session_start();
include 'db.php'; // database connection

// Initialize message variable
$msg = "";

if (isset($_POST['register'])) {
    // Sanitize user input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']); // selected role

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, password, role) 
                VALUES ('$name', '$email', '$hashedPassword', '$role')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php?msg=registered");
            exit();
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register | CRM Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right,rgb(90, 64, 118),rgb(26, 38, 60));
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
        input, select { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ccc; border-radius: 8px; outline: none; }
        button { width: 100%; padding: 12px; margin-top: 25px; background: rgb(15, 30, 56); color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        button:hover { background: rgb(143, 106, 184); }
        p.login-link { text-align: center; margin-top: 20px; color: #555; }
        p.login-link a { color: rgb(44, 60, 87); text-decoration: none; font-weight: bold; }
        p.login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>Registration</h2>
    <p class="message"><?php echo $msg; ?></p>

    <form method="POST" action="">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Select Role:</label>
        <select name="role" required>
            <option value="author">Author</option>
            <option value="user">User</option>
        </select>

        <button type="submit" name="register">Register</button>
    </form>

    <p class="login-link">Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
