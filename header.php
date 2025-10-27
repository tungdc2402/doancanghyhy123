<?php
// Bắt đầu session nếu nó chưa được bắt đầu
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bạn sẽ đặt thẻ <title> riêng cho mỗi trang -->
    <link rel="stylesheet" href="css/menu-style.css"> <!-- CSS cho header và footer -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="main-header">
    <nav class="navbar container">
        <div class="nav-brand">
            <a href="index.php">🎓 E-Learning</a>
        </div>
        <ul class="nav-links">
            <?php if (isset($_SESSION['user_id'])): // Chỉ hiển thị khi đã đăng nhập ?>
                <li><a href="courses.php">Tất cả khóa học</a></li>
                <li><a href="my_courses.php">Khóa học của tôi</a></li>
                <li><a href="notifications.php">Thông báo</a></li>
            <?php endif; ?>
        </ul>
        <ul class="nav-user">
            <?php if (isset($_SESSION['username'])): // Nếu người dùng đã đăng nhập ?>
                <li class="user-welcome">Chào, <?php echo htmlspecialchars($_SESSION['username']); ?>!</li>
                <li><a href="profile.php" class="nav-button">Tài khoản</a></li>
                <li><a href="logout.php" class="nav-button logout">Đăng xuất</a></li>
            <?php else: // Nếu người dùng chưa đăng nhập ?>
                <li><a href="config/login.php" class="nav-button">Đăng nhập</a></li>
                <li><a href="config/register.php" class="nav-button register">Đăng ký</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>