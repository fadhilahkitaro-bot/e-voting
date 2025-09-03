<?php
require_once "./config.php";
require_once "./functions.php";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = $_POST['email']; $pass = $_POST['password'];
  $stmt = $mysqli->prepare("SELECT * FROM users WHERE email=?");
  $stmt->bind_param("s",$email); $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();
  if($user && password_verify($pass,$user['password_hash'])){
    $_SESSION['user_id']=$user['id'];
    $_SESSION['name']=$user['name'];
    $_SESSION['role']=$user['role'];
    if($user['role']=='admin'){ redirect("./dashboard.php"); }
    else{ redirect("vote.php"); }
  } else $error="Email atau password salah!";
}
?>
<link rel="stylesheet" href="./style.css">
<div class="container">
  <h2>Login E-Voting</h2>
  <form method="post">
    <input name="email" type="email" required placeholder="Email">
    <input name="password" type="password" required placeholder="Password">
    <button type="submit">Login</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar</a></p>
  <?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>
