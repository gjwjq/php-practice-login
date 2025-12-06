<?php
  require_once 'db.php';

  $id = $_POST['id'];

  $sql = "SELECT * FROM users WHERE id = '$id'";
  $result = DB::fetch($sql);

  if($result) {
    echo "taken";
  } else {
    echo "ok";
  }