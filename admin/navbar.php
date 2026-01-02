<?php
session_start();
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        nav {
            background-color: #343a40;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .user-info {
            display: flex;
            align-items: center;
        }
        .user-info span {
            margin-right: 10px;
        }
        .welcome {
            color: #ffc107;
            font-weight: bold;
        }
        .admin-name {
            color: #ffffff;
            font-weight: bold;
        }
        .status-dot {
            width: 10px;
            height: 10px;
            background-color: green;
            border-radius: 50%;
            display: inline-block;
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">
            <h2></h2>
        </div>
        <div class="user-info">
            <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] == 'admin') : ?>
                <span class="welcome">Welcome</span>
                <span class="admin-name"><?php echo $_SESSION['admin']; ?></span>
                <span class="status-dot"></span>
            <?php else : ?>
                <span class="admin-name"><?php echo $_SESSION['admin']; ?></span>
                <span class="status-dot"></span>
            <?php endif; ?>
        </div>
    </nav>
</body>
</html>
