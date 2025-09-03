<?php
$mysqli = new mysqli("localhost","root","","kitaro");
if ($mysqli->connect_errno) {
    die("Gagal koneksi DB: ".$mysqli->connect_error);
}
session_start();
?>
