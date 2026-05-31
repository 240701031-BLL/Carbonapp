<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users
WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$user = mysqli_fetch_assoc($result);

$_SESSION['user_id']=$user['id'];
$_SESSION['username']=$user['username'];

header("Location: dashboard.php");

}else{

$error = "Hatalı giriş";

}

}
?>

<!DOCTYPE html>
<html lang="tr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Giriş Yap</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="css/style.css">

</head>

<body>

<div class="auth-page">

<div class="auth-card">

<h1 class="auth-title">
🌱 Giriş Yap
</h1>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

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
name="login">

Giriş Yap

</button>

</form>

<div class="auth-footer">

<a href="register.php">
Hesabın yok mu? Kayıt Ol
</a>

</div>

</div>

</div>

</body>
</html>