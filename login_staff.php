<?php include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $pass = md5($_POST['password']);
    $result = mysqli_query($conn, "SELECT * FROM staff WHERE nama='$nama' AND password='$pass'");
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['staff'] = $nama;
        header('Location: dashboard_staff.php');
    } else {
        $error = "Login gagal!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Login Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #2c3e50;
        }

        .login-box {
            width: 400px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h3 class="text-center">🔐 Staff Saung Tiga</h3>
        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Staff" class="form-control mb-3" required>
            <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>

</html>