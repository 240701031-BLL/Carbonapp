<?php
include 'includes/auth.php';
include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$countSql = "SELECT COUNT(*) as total FROM carbon_data WHERE user_id='$user_id'";
$countResult = mysqli_query($conn,$countSql);
$countData = mysqli_fetch_assoc($countResult);

$avgSql = "SELECT AVG(total_carbon) as average FROM carbon_data WHERE user_id='$user_id'";
$avgResult = mysqli_query($conn,$avgSql);
$avgData = mysqli_fetch_assoc($avgResult);

$lastSql = "SELECT * FROM carbon_data WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 1";
$lastResult = mysqli_query($conn,$lastSql);
$lastData = mysqli_fetch_assoc($lastResult);

$level = "Düşük";

if($lastData){

    if($lastData['total_carbon'] > 120){
        $level = "Yüksek";
    }
    elseif($lastData['total_carbon'] > 50){
        $level = "Orta";
    }

}
?>

<!DOCTYPE html>
<html lang="tr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;

    background:
    linear-gradient(
    135deg,
    #0f2027,
    #203a43,
    #2c5364
    );

    min-height:100vh;
}

/* SIDEBAR */

.sidebar{

    position:fixed;

    width:260px;

    height:100vh;

    background:rgba(255,255,255,0.08);

    backdrop-filter:blur(15px);

    padding:30px 20px;

    border-right:1px solid rgba(255,255,255,0.1);

}

.logo{

    color:white;

    text-align:center;

    margin-bottom:50px;

    font-size:28px;

    font-weight:bold;

}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin-bottom:18px;
}

.sidebar ul li a{

    display:block;

    padding:15px;

    color:white;

    text-decoration:none;

    border-radius:15px;

    transition:0.3s;

    font-size:17px;

}

.sidebar ul li a:hover{

    background:rgba(255,255,255,0.12);

    transform:translateX(5px);

}

/* MAIN */

.main-content{

    margin-left:280px;

    padding:30px;

}

/* TOPBAR */

.topbar{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:30px;

}

.topbar h2{
    color:white;
    font-weight:bold;
}

.user-box{

    display:flex;

    align-items:center;

    gap:10px;

    color:white;

}

.avatar{

    width:45px;

    height:45px;

    border-radius:50%;

    background:linear-gradient(
    135deg,
    #43a047,
    #66bb6a
    );

    display:flex;

    justify-content:center;

    align-items:center;

    font-weight:bold;

    color:white;

}

/* DASHBOARD CARDS */

.dashboard-card{

    border:none;

    border-radius:25px;

    padding:25px;

    color:white;

    box-shadow:0 10px 30px rgba(0,0,0,0.2);

    transition:0.3s;

}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.green-card{

    background:linear-gradient(
    135deg,
    #11998e,
    #38ef7d
    );

}

.blue-card{

    background:linear-gradient(
    135deg,
    #396afc,
    #2948ff
    );

}

.orange-card{

    background:linear-gradient(
    135deg,
    #f7971e,
    #ffd200
    );

}

/* MODERN BOX */

.card-modern,
.graph-card{

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(15px);

    border-radius:25px;

    padding:30px;

    box-shadow:0 10px 30px rgba(0,0,0,0.15);

    color:white;

}

/* FORM */

.form-control{

    border:none;

    border-radius:14px;

    padding:14px;

    background:rgba(255,255,255,0.18);

    color:white;

}

.form-control::placeholder{
    color:#ddd;
}

.form-control:focus{

    box-shadow:none;

    border:2px solid #38ef7d;

    background:rgba(255,255,255,0.2);

    color:white;

}

.btn-success{

    background:linear-gradient(
    135deg,
    #11998e,
    #38ef7d
    );

    border:none;

    border-radius:14px;

    padding:14px;

    font-size:17px;

    font-weight:bold;

}

/* TABLE */

.table{

    color:white;

}

.table tr td,
.table tr th{

    background:transparent !important;

    color:white !important;

}

/* LIST */

.list-group-item{

    background:rgba(255,255,255,0.08);

    color:white;

    border:none;

    margin-bottom:10px;

    border-radius:12px;

}

</style>

</head>

<body>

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
<a href="#">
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

<div class="main-content">

<div class="topbar">

<h2>
🌍 Karbon Dashboard
</h2>

<div class="user-box">

<div class="avatar">
<?php echo strtoupper(substr($_SESSION['username'],0,1)); ?>
</div>

<span>
<?php echo $_SESSION['username']; ?>
</span>

</div>

</div>

<div class="row mb-4">

<div class="col-md-4">

<div class="dashboard-card green-card">

<h5>
Toplam Hesaplama
</h5>

<h2>
<?php echo $countData['total']; ?>
</h2>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card blue-card">

<h5>
Ortalama Karbon
</h5>

<h2>
<?php echo number_format($avgData['average'],1); ?> CO₂
</h2>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card orange-card">

<h5>
Karbon Seviyesi
</h5>

<h2>
<?php echo $level; ?>
</h2>

</div>

</div>

</div>

<div class="row">

<div class="col-lg-6 mb-4">

<div class="card-modern">

<h4 class="mb-4">
🌱 Karbon Hesaplama
</h4>

<form action="hesapla.php"
method="POST">

<input type="number"
name="transport"
class="form-control mb-3"
placeholder="Ulaşım (km)"
required>

<input type="number"
name="electricity"
class="form-control mb-3"
placeholder="Elektrik (kWh)"
required>

<input type="number"
name="water"
class="form-control mb-3"
placeholder="Su Tüketimi (Litre)"
required>

<input type="number"
name="food"
class="form-control mb-3"
placeholder="Beslenme Değeri"
required>

<button class="btn btn-success w-100"
name="hesapla">

Karbon Ayak İzini Hesapla

</button>

</form>

</div>

</div>

<div class="col-lg-6 mb-4">

<div class="graph-card">

<h4 class="mb-4">
📊 Karbon Dağılımı
</h4>

<canvas id="myChart"></canvas>

</div>

</div>

</div>

<div class="row">

<div class="col-lg-8">

<div class="graph-card">

<h4 class="mb-4">
📚 Son Hesaplamalar
</h4>

<table class="table table-hover">

<tr>
<th>Tarih</th>
<th>Karbon</th>
<th>Seviye</th>
</tr>

<?php

$listSql = "SELECT * FROM carbon_data
WHERE user_id='$user_id'
ORDER BY created_at DESC
LIMIT 5";

$listResult = mysqli_query($conn,$listSql);

while($row=mysqli_fetch_assoc($listResult)){

?>

<tr>

<td>
<?php echo $row['created_at']; ?>
</td>

<td>
<?php echo number_format($row['total_carbon'],1); ?>
CO₂
</td>

<td>

<?php

if($row['carbon_level']=="Düşük"){
echo "<span class='badge bg-success'>Düşük</span>";
}
elseif($row['carbon_level']=="Orta"){
echo "<span class='badge bg-warning text-dark'>Orta</span>";
}
else{
echo "<span class='badge bg-danger'>Yüksek</span>";
}

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<div class="col-lg-4">

<div class="graph-card">

<h4 class="mb-4">
🌿 Çevreci Tavsiyeler
</h4>

<ul class="list-group">

<li class="list-group-item">
🚶 Kısa mesafelerde yürüyüş yap
</li>

<li class="list-group-item">
💡 Gereksiz ışıkları kapat
</li>

<li class="list-group-item">
🚲 Bisiklet kullanımını artır
</li>

<li class="list-group-item">
♻️ Geri dönüşüm yap
</li>

</ul>

</div>

</div>

</div>

</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

type: 'doughnut',

data: {

labels: [
'Ulaşım',
'Elektrik',
'Su',
'Beslenme'
],

datasets: [{

label:'Karbon Dağılımı',

data: [

<?php echo $lastData['transport'] ?? 10; ?>,
<?php echo $lastData['electricity'] ?? 20; ?>,
<?php echo $lastData['water'] ?? 5; ?>,
<?php echo $lastData['food'] ?? 15; ?>

],

backgroundColor:[
'#38ef7d',
'#42a5f5',
'#ffd54f',
'#ef5350'
],

borderWidth:3,

borderColor:'#ffffff',

hoverOffset:20

}]

},

options:{

responsive:true,

plugins:{

legend:{

position:'bottom',

labels:{

color:'white',

padding:20,

font:{
size:14
}

}

}

},

cutout:'65%',

animation:{
animateRotate:true,
animateScale:true
}

}

});

</script>

</body>
</html>