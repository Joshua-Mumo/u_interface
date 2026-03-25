<?php
session_start();
require_once "db.php";

$db = new Database();
$conn = $db->connect();

if(isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);

            $success = "Registration successful!";
        } catch(PDOException $e) {
            $error = "Username or Email already exists!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #ffffff; /* white background */
            font-family: Arial, sans-serif;
        }


        .container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 15px;
            color: #2a5298;
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            font-size: 1em;
            border-radius: 5px;
        }

        input {
            border: 1px solid #ccc;
        }

        button {
            background: #2c7be5;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #1a5fd0;
        }

        .msg {
            margin-bottom: 10px;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        a {
            display: block;
            margin-top: 10px;
            text-decoration: none;
            color: #2c7be5;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php 
    if(isset($error)) echo "<p class='msg error'>$error</p>";
    if(isset($success)) echo "<p class='msg success'>$success</p>";
    ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="index.php">Login</a></p>
</div>

</body>
</html>