<?php
global $conn;
session_start();
require_once 'database.php';

$errors = [];

if (isset($_SESSION['user_id'])) {
    header("Location: ../Student/header.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username)) {
        $errors[] = "Tên đăng nhập không được để trống!";
    }

    if (empty($password)) {
        $errors[] = "Mật khẩu không được để trống!";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $user_id, $hashed_password);
            mysqli_stmt_fetch($stmt);
            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;

                header("Location: ../Student/header.php");
                exit;
            } else {
                $errors[] = "❌ Tên đăng nhập hoặc mật khẩu không đúng.";
            }
        } else {
            $errors[] = "❌ Tên đăng nhập hoặc mật khẩu không đúng.";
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
    <title>Form Đăng Nhập</title>
    <link rel="stylesheet" href="../css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="dki">
    <h1>Đăng Nhập</h1>
    <?php
    if (!empty($errors)) {
        echo '<div class="error-box">';
        foreach ($errors as $error) {
            echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
    }
    ?>
    <form action="login.php" method="post">
        <label>Tên Đăng Nhập</label>
        <input type="text" name="username" id="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"><br>

        <label>Password</label>
        <input type="password" name="password" required><br>

        <button>Đăng Nhập</button>
    </form>
    <p class="form-footer">bạn chưa có tài khoản? <a href="register.php">Đăng Ký</a></p>
</div>
</body>
</html>