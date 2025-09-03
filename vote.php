<?php
require_once "./config.php";
require_once "./functions.php";
if(!is_logged_in()) redirect("index.php");

// cek apakah sudah memilih
$stmt=$mysqli->prepare("SELECT * FROM votes WHERE user_id=?");
$stmt->bind_param("i",$_SESSION['user_id']); $stmt->execute();
$hasVoted=$stmt->get_result()->fetch_assoc();

if($_SERVER['REQUEST_METHOD']==='POST' && !$hasVoted){
  $cid=(int)$_POST['candidate_id'];
  $stmt=$mysqli->prepare("INSERT INTO votes(user_id,candidate_id) VALUES(?,?)");
  $stmt->bind_param("ii",$_SESSION['user_id'],$cid);
  if($stmt->execute()) $msg="✅ Suara berhasil disimpan!";
}

$candidates=$mysqli->query("SELECT * FROM candidates")->fetch_all(MYSQLI_ASSOC);
?>
<link rel="stylesheet" href="./style.css">
<div class="container">
  <h2>Halo, <?=htmlspecialchars($_SESSION['name'])?></h2>
  <p><a href="results.php">📊 Lihat Hasil</a> | <a href="logout.php">Logout</a></p>
  <?php if($hasVoted) echo "<p style='color:green'>Anda sudah memilih!</p>"; ?>
  <?php if(!empty($msg)) echo "<p style='color:blue'>$msg</p>"; ?>

  <?php foreach($candidates as $c): ?>
    <div class="card">
      <h3><?=$c['name']?></h3>
      <p><b>Visi:</b> <?=$c['vision']?></p>
      <p><b>Misi:</b> <?=$c['mission']?></p>
      <?php if(!$hasVoted): ?>
      <form method="post">
        <input type="hidden" name="candidate_id" value="<?=$c['id']?>">
        <button type="submit">Pilih</button>
      </form>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
