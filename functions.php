<?php
function is_logged_in(){ return isset($_SESSION['user_id']); }
function is_admin(){ return ($_SESSION['role'] ?? '') === 'admin'; }
function redirect($url){ header("Location: $url"); exit; }
?>
