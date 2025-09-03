<?php
require_once "./config.php"; require_once "./functions.php";
if(!is_admin()) die("Akses ditolak");
$users=$mysqli->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch_assoc()['c'];
$cand=$mysqli->query("SELECT COUNT(*) c FROM candidates")->fetch_assoc()['c'];
$votes=$mysqli->query("SELECT COUNT(*) c FROM votes")->fetch_assoc()['c'];
?>
<link rel="stylesheet" href="./style.css">
<div class="container">
  <h2>⚙️ Dashboard Admin</h2>
  <p>Jumlah Pemilih: <?=$users?></p>
  <p>Jumlah Kandidat: <?=$cand?></p>
  <p>Total Suara: <?=$votes?></p>
  <a href="candidates.php">Kelola Kandidat</a> | 
  <a href="./results.php">Lihat Hasil</a> | 
  <a href="./logout.php">Logout</a>
</div>
