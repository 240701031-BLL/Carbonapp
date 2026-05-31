<?php
include 'includes/auth.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn,$sql);
$user = mysqli_fetch_assoc($result);

$countSql = "SELECT COUNT(*) as total FROM carbon_data WHERE user_id='$user_id'";
$countResult = mysqli_query($conn,$countSql);
$countData = mysqli_fetch_assoc($countResult);
?>

<!DOCTYPE html>
<html lang="tr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="css/style.css">

</head>

<body>

<div class="sidebar">

<h2 class="logo">
🌱 CarbonApp
</h2>

<ul>

<li><a href="dashboard.php">🏠 Dashboard</a></li>

<li><a href="gecmis.php">📊 Geçmiş Sonuçlar</a></li>

<li><a href="profil.php">👤 Profil</a></li>

<li><a href="ayarlar.php">⚙️ Ayarlar</a></li>

<li><a href="logout.php">🚪 Çıkış Yap</a></li>

</ul>

</div>

<div class="main-content">

<div class="topbar">

<h2>
👤 Profil
</h2>

<div class="avatar">
<?php echo strtoupper(substr($_SESSION['username'],0,1)); ?>
</div>

</div>

<div class="glass-card">

<h2 class="mb-4">
Profil Bilgileri
</h2>

<div class="row">

<div class="col-md-6 mb-4">

<h5>Kullanıcı Adı</h5>

<p>
<?php echo $user['username']; ?>
</p>

</div>

<div class="col-md-6 mb-4">

<h5>Email</h5>

<p>
<?php echo $user['email']; ?>
</p>

</div>

<div class="col-md-6 mb-4">

<h5>Toplam Hesaplama</h5>

<p>
<?php echo $countData['total']; ?>
</p>

</div>

<div class="col-md-6 mb-4">

<h5>Hesap Oluşturma Tarihi</h5>

<p>
<?php echo $user['created_at']; ?>
</p>

</div>

</div>

</div>

</div>

</body>
</html>