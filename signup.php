<?php
require_once "db.php";

$id = $_POST['id'];
$pw = $_POST['pw'];
$name = $_POST['name'];
$email = $_POST['email'];

$sql_check = "SELECT * FROM users WHERE id = '$id'";
$check = DB::fetch($sql_check);

if ($check) {
  echo "<script>
    alert('id already exist')
    history.back()
  </script>"; exit;
}

$salt = uniqid();
$enc_pw = hash("sha256", $pw . $salt);

$sql = "INSERT INTO users (id, pw, name, email, salt, regist_day)
VALUES ('$id','$enc_pw','$name','$email','$salt',NOW())";

DB::exec($sql);

echo "<script>
alert('sign up completed. please sign in.')
location.href = 'index.php'

</script>";
