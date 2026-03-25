<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Body */
        body {
            background: #f4f6f9; /* grey background */
            height: 100vh;
        }

        /* Top header */
        .header {
            width: 100%;
            background: #2c7be5;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
        }

        /* Main content */
        .content {
            height: calc(100vh - 80px);
            display: flex;
            flex-direction: column;
            justify-content: center; /* vertical center */
            align-items: center;     /* horizontal center */
            text-align: center;
        }

        .content p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        /* Logout button */
        .logout-btn {
            background: #dc3545; /* red */
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .logout-btn:hover {
            background: #b02a37;
        }
    </style>

</head>
<body>

<!-- Top Full Width Header -->
<div class="header">
    Welcome to the Dashboard
</div>

<!-- Centered Content -->
<div class="content">
    <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</p>

    <a href="logout.php">
        <button class="logout-btn">Logout</button>
    </a>
</div>

</body>
</html>