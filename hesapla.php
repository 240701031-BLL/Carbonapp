<?php
session_start();
include 'includes/db.php';

if(isset($_POST['hesapla'])){

$transport = $_POST['transport'];
$electricity = $_POST['electricity'];
$water = $_POST['water'];
$food = $_POST['food'];

$transportCarbon = $transport * 0.21;
$electricityCarbon = $electricity * 0.43;
$waterCarbon = $water * 0.001;
$foodCarbon = $food * 1.5;

$total =
$transportCarbon +
$electricityCarbon +
$waterCarbon +
$foodCarbon;

if($total < 50){
    $level = "Düşük";
}
elseif($total < 120){
    $level = "Orta";
}
else{
    $level = "Yüksek";
}

$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO carbon_data
(user_id,transport,electricity,water,food,total_carbon,carbon_level)
VALUES
('$user_id','$transport','$electricity','$water','$food','$total','$level')";

mysqli_query($conn,$sql);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sonuç</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container mt-5">

<div class="card shadow-lg p-5 text-center">

<h1 class="text-success">Toplam Karbon Ayak İzi</h1>

<h2><?php echo number_format($total,2); ?> CO₂</h2>

<?php
if($level == "Düşük"){
    echo "<div class='alert alert-success mt-4'>Karbon seviyeniz düşük</div>";
}
elseif($level == "Orta"){
    echo "<div class='alert alert-warning mt-4'>Karbon seviyeniz orta düzeyde</div>";
}
else{
    echo "<div class='alert alert-danger mt-4'>Karbon seviyeniz yüksek</div>";
}
?>

<a href="dashboard.php" class="btn btn-success mt-3">
Panele Dön
</a>

</div>

</div>

</body>
</html>