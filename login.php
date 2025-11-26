<?php include '../db.php'; session_start();
$err=''; if(isset($_POST['login'])){
  $email=mysqli_real_escape_string($conn,$_POST['email']);
  $pass=$_POST['password'];
  $q=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND is_admin=1 LIMIT 1");
  if($u=mysqli_fetch_assoc($q)){
    if(password_verify($pass,$u['password'])){
      $_SESSION['admin_id']=$u['id']; header("Location: dashboard.php"); exit;
    }
  }
  $err='Invalid admin login';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><meta name="viewport"content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../style.css"></head><body>
<div style="max-width:420px;margin:60px auto"><div class="card">
  <h2>Admin Login</h2>
  <?php if($err) echo \"<p style='color:red'>$err</p>\"; ?>
  <form method="post">
    <input name="email" type="email" required placeholder="Admin email">
    <input name="password" type="password" required placeholder="Password">
    <button name="login" type="submit">Login</button>
  </form>
</div></div></body></html>
