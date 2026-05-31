<?php
include 'includes/auth.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn,$sql);
$user = mysqli_fetch_assoc($result);

/* PROFIL GUNCELLE */

if(isset($_POST['update'])){

$username = $_POST['username'];
$email = $_POST['email'];

$updateSql = "UPDATE users
SET username='$username',
email='$email'
WHERE id='$user_id'";

mysqli_query($conn,$updateSql);

$_SESSION['username']=$username;

header("Location: ayarlar.php");

}

/* SIFRE GUNCELLE */

if(isset($_POST['password_update'])){

$password = md5($_POST['password']);

$passwordSql = "UPDATE users
SET password='$password'
WHERE id='$user_id'";

mysqli_query($conn,$passwordSql);

header("Location: ayarlar.php");

}
?>

<!DOCTYPE html>
<html lang="tr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Ayarlar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="css/style.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2 class="logo">
🌱 CarbonApp
</h2>

<ul>

<li>
<a href="dashboard.php">
🏠 Dashboard
</a>
</li>

<li>
<a href="gecmis.php">
📊 Geçmiş Sonuçlar
</a>
</li>

<li>
<a href="profil.php">
👤 Profil
</a>
</li>

<li>
<a href="ayarlar.php">
⚙️ Ayarlar
</a>
</li>

<li>
<a href="logout.php">
🚪 Çıkış Yap
</a>
</li>

</ul>

</div>

<!-- MAIN -->

<div class="main-content">

<div class="topbar">

<h2>
⚙️ Ayarlar
</h2>

<div class="avatar">
<?php echo strtoupper(substr($_SESSION['username'],0,1)); ?>
</div>

</div>

<div class="row">

<!-- PROFIL -->

<div class="col-lg-6 mb-4">

<div class="glass-card">

<h3 class="mb-4">
👤 Profil Bilgileri
</h3>

<form method="POST">

<input type="text"
name="username"
class="form-control mb-3"
value="<?php echo $user['username']; ?>">

<input type="email"
name="email"
class="form-control mb-4"
value="<?php echo $user['email']; ?>">

<button class="btn-green"
name="update">

Bilgileri Güncelle

</button>

</form>

</div>

</div>

<!-- SIFRE -->

<div class="col-lg-6 mb-4">

<div class="glass-card">

<h3 class="mb-4">
🔒 Şifre Güncelle
</h3>

<form method="POST">

<input type="password"
name="password"
class="form-control mb-4"
placeholder="Yeni Şifre">

<button class="btn-green"
name="password_update">

Şifreyi Güncelle

</button>

</form>

</div>

</div>

</div>

<!-- HESAP -->

<div class="glass-card">

<h3 class="mb-4">
🚪 Hesap İşlemleri
</h3>

<a href="logout.php"
class="btn btn-danger px-4 py-2">

Çıkış Yap

</a>

</div>

</div>

</body>
</html>