<?php
require_once "./config.php"; require_once "./functions.php";
if(!is_admin()) die("Forbidden");

if($_SERVER['REQUEST_METHOD']==='POST'){
  if($_POST['action']=='add'){
    $stmt=$mysqli->prepare("INSERT INTO candidates(name,vision,mission) VALUES(?,?,?)");
    $stmt->bind_param("sss",$_POST['name'],$_POST['vision'],$_POST['mission']);
    $stmt->execute();
  } elseif($_POST['action']=='delete'){
    $stmt=$mysqli->prepare("DELETE FROM candidates WHERE id=?");
    $stmt->bind_param("i",$_POST['id']); $stmt->execute();
  }
}
$candidates=$mysqli->query("SELECT * FROM candidates");
?>
<link rel="stylesheet" href="./style.css">
<div class="container">
  <h2>Kelola Kandidat</h2>
  <form method="post">
    <input type="hidden" name="action" value="add">
    <input name="name" placeholder="Nama kandidat" required>
    <textarea name="vision" placeholder="Visi"></textarea>
    <textarea name="mission" placeholder="Misi"></textarea>
    <button type="submit">Tambah Kandidat</button>
  </form>
  <h3>Daftar Kandidat</h3>
  <?php while($c=$candidates->fetch_assoc()): ?>
    <div class="card">
      <b><?=$c['name']?></b>
      <form method="post" style="display:inline">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?=$c['id']?>">
        <button type="submit">Hapus</button>
      </form>
    </div>
  <?php endwhile; ?>
  <a href="./dashboard.php">keluar</a>
</div>
