<?php
session_start();

if(!isset($_SESSION["username"])){
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e0f7fa 0%, #80deea 50%, #00acc1 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 96, 100, 0.15);
            text-align: center;
            max-width: 400px;
            width: 90%;
            border-top: 5px solid #00838f;
        }

        .avatar {
            width: 70px;
            height: 70px;
            background-color: #e0f7fa;
            color: #00838f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            font-size: 28px;
            font-weight: bold;
        }

        h2 {
            color: #006064;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .username {
            color: #00838f;
            font-weight: 700;
        }

        p {
            color: #546e7a;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .btn-logout {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background-color: #0097a7;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 151, 167, 0.3);
        }

        .btn-logout:hover {
            background-color: #006064;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 96, 100, 0.4);
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="avatar">
            <?= mb_substr($_SESSION["username"], 0, 1, 'UTF-8') ?>
        </div>
        <h2>สวัสดีคุณ <span class="username"><?= htmlspecialchars($_SESSION["username"]) ?></span></h2>
        <p>ยินดีต้อนรับเข้าสู่ระบบ</p>
        
        <a href="logout.php" class="btn-logout">ออกจากระบบ</a>
    </div>

</body>
</html>