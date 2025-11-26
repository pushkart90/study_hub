<?php
include 'db.php'; session_start();
$err=''; if(isset($_POST['register'])){
  $name=mysqli_real_escape_string($conn,$_POST['name']);
  $email=mysqli_real_escape_string($conn,$_POST['email']);
  $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
  if(mysqli_query($conn,"INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')")){
    header("Location: login.php?registered=1"); exit;
  } else $err="Error or email already used.";
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Register</title><meta name="viewport"content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"></head><body>
<div style="max-width:420px;margin:60px auto"><div class="card">
  <h2>Create account</h2>
  <?php if($err) echo \"<p style='color:red'>$err</p>\"; ?>
  <form method="post">
    <input name="name" placeholder="Your name" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
  </form>
  <p style="margin-top:10px">Already have an account? <a href="login.php">Login</a></p>
</div></div></body></html>
