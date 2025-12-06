<?php
require_once "db.php";
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['id'] != 'admin') {
  echo "<script>
    alert('this page is only allowed for admin.')
    location.href = 'index.php'
  </script>"; exit;
}

$sql = "SELECT * FROM users";
$list = DB::fetchAll($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    * {
      padding: 0;
      margin: 0;
      text-decoration: none;
      list-style: none;
      box-sizing: border-box;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 59px;
      width: 100vw;
      height: 100px;
      box-shadow: 0 0 5px black;
    }

    header a {
      text-shadow: 3px 3px 3px #707070ff;
    }

    .hdwrap {
      display: flex;
      flex-direction: column;

      &>p {
        cursor: pointer;
        user-select: none;
        text-shadow: 3px 3px 3px #707070ff;

      }
    }
    main{
      padding: 50px;
    }
    table{
      margin-top: 50px;
      justify-self: center;
      border-collapse: collapse;
    }
    th, td{
      border: 1px solid black;
      padding: 10px 20px;
      text-align: center;
    }
  </style>
</head>
<body>
  <header>
    <a href="index.php">logo</a>
   
    <div class="hdwrap">
      <p>sign up</p>
      <p>sign in</p>
    </div>
  </header>
  <main>
    <a href="index.php">go back to main page</a>
    <table>
      <thead>
        <tr>
          <th>index</th>
          <th>id</th>
          <th>name</th>
          <th>password</th>
          <th>email</th>
          <th>regist_day</th>
          <th>management</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($list as $member): ?>
        <tr>
          <td><?php echo $member['idx']?></td>
          <td><?php echo $member['id']?></td>
          <td><?php echo $member['name']?></td>
          <td><?php echo $member['pw']?></td>
          <td><?php echo $member['email']?></td>
          <td><?php echo $member['regist_day']?></td>
          <td><a style="color: red;" href="delete.php?idx=<?php echo $member['idx']; ?>"  onclick="return confirm('are you sure about delete this account?')">delete</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>