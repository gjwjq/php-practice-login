<?php
require_once "db.php";
session_start();

$id = $_POST['id'];
$pw = $_POST['pw'];

$sql = "SELECT * FROM users WHERE id = '$id'";
$user = DB::fetch($sql);

if (!$user) {
  echo "<script>
    alert('id is not exist.')
    history.back()
  </script>"; exit;
}

$salt = $user['salt'];
$enc_pw = hash('sha256', $pw . $salt);

if ($enc_pw === $user['pw']) {
  $_SESSION['user'] = $user;
  echo "<script>
    alert('sign in completed. welcome.')
    location.href = 'index.php'
  </script>"; 
} else {
  echo "<script>
  alert('cant find password.')
  </script>";
}