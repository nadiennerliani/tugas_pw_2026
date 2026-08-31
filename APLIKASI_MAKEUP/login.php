<?php
include 'koneksi.php';
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $data['role'];
        $_SESSION['id_user'] = $data['id_user'];
        header("location: dashboard.php");
    } else {
        echo "<script>alert('Login Gagal! Periksa username & password.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Toko Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center vh-100">
    <div class="container text-center" style="max-width: 400px;">
        <h3 class="mb-3">✨ Glow & Glam POS</h3>
        <p class="text-muted mb-4">Silakan login ke akun Anda</p>
        <form method="POST" class="p-4 shadow-sm text-start">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 py-2">Masuk</button>
        </form>
    </div>
</body>
</html>