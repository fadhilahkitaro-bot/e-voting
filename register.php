<?php
require_once "./config.php";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name']; $email=$_POST['email']; $pass=$_POST['password'];
  $hash=password_hash($pass,PASSWORD_DEFAULT);
  $stmt=$mysqli->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'user')");
  $stmt->bind_param("sss",$name,$email,$hash);
  if($stmt->execute()){ header("Location: index.php"); exit; }
  else $error="Email sudah digunakan!";
}
?>
<link rel="stylesheet" href="./style.css">
<div class="container">
  <h2>Registrasi</h2>
  <form method="post">
    <input name="name" required placeholder="Nama lengkap">
    <input name="email" type="email" required placeholder="Email">
    <input name="password" type="password" required placeholder="Password">
    <button type="submit">Daftar</button>
  </form>
  <p><a href="index.php">Sudah punya akun? Login</a></p>
  <?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>
