<?php
session_start();
require_once "db.php";

$db = new Database();
$conn = $db->connect();

$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(!empty($username) && !empty($password)) {

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: dashboard.php");
            exit();

        } else {
            $msg = "Invalid username or password!";
        }

    } else {
        $msg = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #ffffff; /* white background */
            font-family: Arial, sans-serif;
        }

        .form{
            background:white;
            padding:30px;
            width:350px;
            border-radius:10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align:center;
        }

        h3{
            margin-bottom:15px;
            color:#2a5298;
        }

        input, button{
            width:100%;
            padding:10px;
            margin:8px 0;
            font-size:1em;
            border-radius:5px;
        }

        input{
            border:1px solid #ccc;
        }

        button{
            background:#2c7be5;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#1a5fd0;
        }

        .msg{
            color:red;
            margin-bottom:10px;
        }

        a{
            display:block;
            margin-top:10px;
            text-decoration:none;
            color:#2c7be5;
        }

        a:hover{
            text-decoration:underline;
        }

        .show-pass{
            display:flex;
            align-items:center;
            font-size:0.9em;
            margin-top:5px;
        }

        .show-pass input{
            width:auto;
            margin-right:6px;
        }
    </style>
</head>
<body>

<div class="form">
    <h3>Login</h3>

    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" id="password" placeholder="Password" required>

        <div class="show-pass">
            <input type="checkbox" id="togglePassword">
            <label for="togglePassword">Show password</label>
        </div>

        <button type="submit">Login</button>
    </form>

    <a href="register.php">No account? Register</a>
</div>

<script>
    // Show/Hide Password Toggle
    const togglePassword = document.getElementById("togglePassword");
    const password = document.getElementById("password");

    togglePassword.addEventListener("change", function() {
        password.type = this.checked ? "text" : "password";
    });
</script>

</body>
</html>
