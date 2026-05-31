<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "karbon_db"
);

if(!$conn){
    die("Veritabanı bağlantı hatası");
}

?>