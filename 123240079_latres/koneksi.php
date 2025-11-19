<?php

$hostname = "localhost";
$port = 3306;
$username = "root";
$password = "";
$database = "toko_kue";

$mysqli = new mysqli($hostname, $username, $password, $database, $port);
if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}