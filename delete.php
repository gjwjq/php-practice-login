<?php
  require_once('db.php');
  session_start();

  if(!isset($_SESSION['user']) || $_SESSION['user']['id'] != 'admin') {
    echo "<script>alert('this page only allowed for admin.')
    history.back()</script>";
    exit;
  }

  $idx = $_GET['idx'];
  $sql = "DELETE FROM users WHERE idx = $idx";

  DB::exec($sql);

  echo "<script>
    alert('delete completed')
    location.href = 'admin.php'
  </script>";  