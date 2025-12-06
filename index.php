<?php
require_once "db.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>

<body>
  <header>
    <a href="index.php">logo</a>
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] == 'admin'): ?>
      <a href="admin.php">admin</a>
    <?php endif; ?>
    <div class="hdwrap">
      <p class="signupbtn">sign up</p>
      <p class="signinbtn">sign in</p>
    </div>
  </header>
  <div class="upPop">
    <div class="form-wrap">
      <form action="signup.php" method="post">
        <p>id : <input type="text" name="id" required></p>
        <p>password : <input type="password" name="pw" required></p>
        <p>name : <input type="text" name="name" required></p>
        <p>email : <input type="email" name="email" required></p>
        <button type="submit">sign up</button>
      </form>
      <button class="close">close</button>
    </div>
  </div>
  <div class="inPop">
    <div class="form-wrap">
      <form action="signin.php" method="post">
        <p>id : <input type="text" name="id" required></p>
        <p>password : <input type="password" name="pw" required></p>
        <button type="submit">sign in</button>
      </form>
      <button class="close">close</button>
    </div>
  </div>
  <main>
    <?php if (isset($_SESSION['user'])): ?>
      <h1 class="welcome"><span style="font-size:140px;"><?php echo $_SESSION['user']['name']; ?></span>, welcome.</h1>
      <a href="logout.php" onclick="return confirm('are you sure?')" style="color: #7c7c7cff;">logout?</a>
    <?php else : ?>
      <h1 class="welcome">please <span style="text-decoration:underline; cursor:pointer; " class="signinbtn">sign in</span>.</h1>
      <p>you dont have account? <span style="text-decoration:underline; cursor:pointer; " class="signupbtn">click here</span></p>
    <?php endif; ?>

  </main>
</body>
<script>
  const signUp = document.querySelectorAll('.signupbtn')
  const signIn = document.querySelectorAll('.signinbtn')
  const upPop = document.querySelector('.upPop')
  const inPop = document.querySelector('.inPop')
  const close = document.querySelectorAll('.close')
  signUp.forEach((e) => {
    e.addEventListener('click', () => {
      upPop.style.display = 'flex'
    })
  })
  signIn.forEach((e) => {
    e.addEventListener('click', () => {
      inPop.style.display = 'flex'
    })
  })


  close.forEach((e) => {
    e.addEventListener('click', () => {
      upPop.style.display = 'none'
      inPop.style.display = 'none'
    })
  })
</script>

</html>