<?php
session_start();
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh điều hướng có Profile</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: white;
            transition: background-color 0.3s, color 0.3s;
        }
        .topnav {
            overflow: visible;
            background-color: #1976D2;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 10;
        }
        .topnav img {
            height: 40px;
            margin-left: 10px;
            margin-right: 10px;
        }
        .topnav a {
            color: #f2f2f2;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-size: 17px;
        }
        .topnav a:hover {
            background-color: #ddd;
            color: black;
        }
        .topnav .icon {
            display: none;
        }
        .dropdown {
            position: relative;
            display: inline-block;
            margin-left: auto;
            margin-right: 10px;
        }
        .dropbtn {
            background-color: transparent;
            border: none;
            color: white;
            padding: 14px 16px;
            font-size: 17px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .dropbtn img {
            width: 28px;
            height: 28px;
            border-radius: 50%;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 180px;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
            z-index: 1000;
            border-radius: 5px;
        }
        .dropdown-content a, .dropdown-content button {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 15px;
        }
        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background-color: #f1f1f1;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }

        @media screen and (max-width: 600px) {
            .topnav a:not(:first-child) {display: none;}
            .topnav a.icon {display: block; margin-left: auto;}
            .dropdown {display: none;}
        }
        @media screen and (max-width: 600px) {
            .topnav.responsive {
                flex-direction: column;
                align-items: flex-start;
            }
            .topnav.responsive .icon {
                position: absolute;
                right: 0;
                top: 0;
            }
            .topnav.responsive a {
                display: block;
                text-align: left;
                width: 100%;
            }
            .topnav.responsive .dropdown {
                display: block;
                width: 100%;
                text-align: left;
            }
        }

        body.dark-mode {
            background-color: #121212;
            color: white;
        }
        body.dark-mode .topnav { background-color: #333; }
        body.dark-mode .dropdown-content { background-color: #333; color: white; }
        body.dark-mode .dropdown-content a,
        body.dark-mode .dropdown-content button { color: white; }
        body.dark-mode .dropdown-content a:hover,
        body.dark-mode .dropdown-content button:hover { background-color: #444; }
    </style>
</head>
<body>

<div class="topnav" id="myTopnav">
    <img src="../img/logo.png" alt="Logo">
    <a href="home.php" class="active">Trang Chủ</a>
    <a href="course.php">Đăng Ký Khóa Học</a>
    <a href="mycourse.php">Khóa Học Của Tôi</a>
    <a href="ask.php">Bài Tập Và Kiểm Tra</a>
    <a href="contact.php">Liên Hệ</a>
    <a href="result.php">Kết Quả Học Tập</a>

    <?php if(isset($_SESSION['username'])): ?>
        <div class="dropdown">
            <button class="dropbtn">
                <?php
                require_once '../config/database.php';
                $username = $_SESSION['username'];
                $avatarQuery = mysqli_query($conn, "SELECT avatar FROM users WHERE username='$username'");
                $avatarData = mysqli_fetch_assoc($avatarQuery);
                $avatarPath = "../" . ($avatarData['avatar'] ?? "uploads/avatars/default.png");
                if (!file_exists($avatarPath)) {
                    $avatarPath = "https://cdn-icons-png.flaticon.com/512/847/847969.png";
                }
                ?>
                <img src="<?= htmlspecialchars($avatarPath) ?>" alt="Avatar">
                <?php echo htmlspecialchars($_SESSION['username']); ?>

                <i class="fa fa-caret-down"></i>
            </button>
            <div class="dropdown-content">
                <a href="profile.php">👤 Hồ Sơ Cá Nhân</a>
                <button onclick="toggleDarkMode()">🌗 Chế Độ Ngày / Đêm</button>
                <a href="?logout=true">🚪 Đăng Xuất</a>
            </div>
        </div>
    <?php else: ?>
        <div style="margin-left:auto; margin-right:20px;">
            <a href="../config/login.php">🔑 Đăng Nhập</a>
            <a href="../config/register.php">📝 Đăng Ký</a>
        </div>
    <?php endif; ?>

    <a href="javascript:void(0);" class="icon" onclick="myFunction()">
        <i class="fa fa-bars"></i>
    </a>
</div>

<script>
    function myFunction() {
        var x = document.getElementById("myTopnav");
        if (x.className === "topnav") {
            x.className += " responsive";
        } else {
            x.className = "topnav";
        }
    }

    function toggleDarkMode() {
        document.body.classList.toggle("dark-mode");
        localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
    }

    if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
    }
</script>

</body>
</html>
