<?php
global $conn;
session_start();
require_once 'database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];
    $role     = isset($_POST['role']) ? (int)$_POST['role'] : 0; // 0 = SV, 1 = GV

    if (strlen($username) < 8 || strlen($username) > 20) {
        $errors[] = "Username phải từ 8 đến 20 kí tự.";
    }

    if (empty($password)) {
        $errors[] = "Password không được để trống!";
    } elseif (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)
    ) {
        $errors[] = "Password phải có ít nhất 8 ký tự, chứa chữ hoa, chữ thường, số và ký tự đặc biệt!";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "❌ Email không hợp lệ!";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "❌ Tên đăng nhập đã tồn tại.";
        }
        mysqli_stmt_close($stmt);
    }
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, phone, password, role, create_at) VALUES (?, ?, ?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "ssssi", $username, $email, $phone, $hashed_password, $role);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Đăng ký thành công!'); window.location.href = 'login.php';</script>";
            exit;
        } else {
            $errors[] = "Lỗi hệ thống. Vui lòng thử lại.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Đăng Ký</title>
    <link rel="stylesheet" href="../css/regis.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        .role-select {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        .role-option {
            flex: 1;
            text-align: center;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }
        .role-option input {
            display: none;
        }
        .role-option:hover {
            border-color: #007bff;
        }
        .role-option.selected {
            border-color: #007bff;
            background-color: #e6f0ff;
            color: #007bff;
        }
    </style>
</head>
<body>
<div class="dki">
    <h1>Đăng Ký</h1>
    <?php
    if (!empty($errors)) {
        echo '<div class="error-box">';
        foreach ($errors as $error) {
            echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
    }
    ?>

    <form action="register.php" method="post">
        <label>Tên Đăng Nhập</label>
        <input type="text" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"><br>

        <label>Email</label>
        <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"><br>

        <label>Số Điện Thoại</label>
        <input type="tel" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"><br>

        <label>Password</label>
        <input type="password" name="password" required><br>

        <label>Loại tài khoản</label>
        <div class="role-select">
            <label class="role-option <?php echo (isset($_POST['role']) && $_POST['role'] == '0') ? 'selected' : '' ?>">
                <input type="radio" name="role" value="0" <?php echo (!isset($_POST['role']) || $_POST['role'] == '0') ? 'checked' : '' ?>>
                👨‍🎓 Sinh viên
            </label>
            <label class="role-option <?php echo (isset($_POST['role']) && $_POST['role'] == '1') ? 'selected' : '' ?>">
                <input type="radio" name="role" value="1" <?php echo (isset($_POST['role']) && $_POST['role'] == '1') ? 'checked' : '' ?>>
                👨‍🏫 Giảng viên
            </label>
        </div>

        <button>Đăng Ký</button>
    </form>

    <p class="form-footer">Bạn đã có tài khoản? <a href="login.php">Đăng Nhập</a></p>
</div>

<script>
    document.querySelectorAll('.role-option').forEach(option => {
        option.addEventListener('click', () => {
            document.querySelectorAll('.role-option').forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
            option.querySelector('input').checked = true;
        });
    });
</script>
</body>
</html>
