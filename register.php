<?php
include 'includes/db.php';

if(isset($_POST['register'])){

$username = $_POST['username'];
$email = $_POST['email'];
$password = md5($_POST['password']);

$sql = "INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

mysqli_query($conn,$sql);

header("Location: login.php");

}
?>

<!DOCTYPE html>
<html lang="tr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Kayıt Ol</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="css/style.css">

</head>

<body>

<div class="auth-page">

<div class="auth-card">

<h1 class="auth-title">
🚀 Kayıt Ol
</h1>

<form method="POST">

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Kullanıcı Adı"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-4"
placeholder="Şifre"
required>

<button class="btn-green"
name="register">

Kayıt Ol

</button>

</form>

<div class="auth-footer">

<a href="login.php">
Zaten hesabın var mı? Giriş Yap
</a>

</div>

</div>

</div>

</body>
</html>