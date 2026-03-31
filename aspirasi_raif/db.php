<?php 
    $hostname = 'localhost';    
    $username = 'root';
    $password = '';
    $dbname = 'db_aspirasi_siswa';
    $port = 4306;
    
    $conn = mysqli_connect($hostname, $username, $password, $dbname, $port) or die ('Gagal terhubung ke database');
?>
