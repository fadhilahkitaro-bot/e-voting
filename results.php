<?php
require_once "./config.php";
$res=$mysqli->query("SELECT c.name, COUNT(v.id) as total
 FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id
 GROUP BY c.id");
?>
<link rel="stylesheet" href="./style.css">
<div class="container">
  <h2>📊 Hasil Voting</h2>
  <table border=1 width="100%" style="text-align:center">
  <tr><th>Kandidat</th><th>Jumlah Suara</th></tr>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr><td><?=$r['name']?></td><td><?=$r['total']?></td></tr>
  <?php endwhile; ?>
  </table>
  <p><a href="vote.php">Kembali</a></p>
</div>
