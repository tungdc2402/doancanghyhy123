<?php
include 'header.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/database.php';
if (!isset($_SESSION['username'])) {
    header("Location: ../config/login.php");
    exit();
}

$avatarPath = "../uploads/avatars/default.png";
$username = $_SESSION['username'] ?? null;

if ($username) {
    $sql = "SELECT avatar FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($result);
    if (!empty($data['avatar']) && file_exists("../" . $data['avatar'])) {
        $avatarPath = "../" . $data['avatar'];
    }
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $gender   = $_POST['gender'];
    $dob      = $_POST['dob'];
    $phone    = $_POST['phone'];
    $email    = $_POST['email'];
    $address  = $_POST['address'];
    $city     = $_POST['city'];

    // Xử lý upload ảnh đại diện
    $avatar = $user['avatar'];
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $target_dir = "../uploads/avatars/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = basename($_FILES["avatar"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
                $avatar = "uploads/avatars/" . time() . "_" . $file_name;
            }
        }
    }

    $sql = "UPDATE users SET 
                fullname='$fullname',
                gender='$gender',
                dob='$dob',
                phone='$phone',
                email='$email',
                address='$address',
                city='$city',
                avatar='$avatar'
            WHERE username='$username'";

    if (mysqli_query($conn, $sql)) {
        $message = "Cập nhật thành công!";
        // refresh lại user data
        $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        $user = mysqli_fetch_assoc($result);
    } else {
        $message = "Lỗi: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ Sơ Cá Nhân</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f5f5f5;
        }
        .container {
            width: 600px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #1976D2;
        }
        form label {
            font-weight: bold;
        }
        form input, select, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #1976D2;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1565C0;
        }
        .message {
            text-align: center;
            color: green;
            font-weight: bold;
        }
        .avatar-preview {
            text-align: center;
            margin-bottom: 20px;
        }
        .avatar-preview img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #1976D2;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Thông Tin Cá Nhân</h2>
    <?php if(isset($message)) echo "<p class='message'>$message</p>"; ?>
    <div class="avatar-preview">
        <img src="../<?= htmlspecialchars($user['avatar'] ?? 'uploads/avatars/default.png') ?>" alt="Avatar">
    </div>
    <form method="POST" enctype="multipart/form-data">
        <label>Ảnh đại diện</label>
        <input type="file" name="avatar" accept="image/*">

        <label>Họ và tên</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" required>

        <label>Giới tính</label>
        <select name="gender">
            <option value="Nam" <?= ($user['gender']=='Nam')?'selected':'' ?>>Nam</option>
            <option value="Nữ" <?= ($user['gender']=='Nữ')?'selected':'' ?>>Nữ</option>
            <option value="Khác" <?= ($user['gender']=='Khác')?'selected':'' ?>>Khác</option>
        </select>

        <label>Ngày sinh</label>
        <input type="date" name="dob" value="<?= htmlspecialchars($user['dob'] ?? '') ?>">

        <label>Số điện thoại</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">

        <label>Địa chỉ</label>
        <textarea name="address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>

        <label>Tỉnh / Thành phố</label>
        <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>">

        <button type="submit">💾 Lưu thay đổi</button>

    </form>
</div>
</body>
</html>
