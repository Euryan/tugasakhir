<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "belajar_iot";

$conn = mysqli_connect($servername, $username, $password, $database);

if($conn){
    //echo "Berhasil Terhubung Ke DataBase";
} else {
    die("Gagal Terhubung: ". mysqli_connect_error);
}

?>