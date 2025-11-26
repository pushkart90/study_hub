<?php include '../db.php'; session_start();
if(!isset($_SESSION['admin_id'])) header("Location: login.php");
$msg=''; if(isset($_POST['add'])){
  $name=mysqli_real_escape_string($conn,$_POST['name']);
  $url=mysqli_real_escape_string($conn,$_POST['url']);
  $cat=intval($_POST['category_id']);
  $icon=mysqli_real_escape_string($conn,$_POST['icon_svg']);
  $desc=mysqli_real_escape_string($conn,$_POST['description']);
  mysqli_query($conn,"INSERT INTO platforms (category_id,name,url,icon_svg,description) VALUES ($cat,'$name','$url','$icon','$desc')");
  $msg='Platform added';
}
$cats = mysqli_query($conn,"SELECT * FROM categories ORDER BY name");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Platform</title><meta name="viewport"content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../style.css"></head><body>
<div style="max-width:700px;margin:40px auto"><div class="card">
  <h2>Add Platform</h2>
  <?php if($msg) echo \"<p style='color:green'>$msg</p>\"; ?>
  <form method="post">
    <input name="name" placeholder="Platform name" required>
    <input name="url" placeholder="https://..." required>
    <select name="category_id" required>
      <?php while($c=mysqli_fetch_assoc($cats)) echo \"<option value='{$c['id']}'>\".htmlspecialchars($c['name']).\"</option>\"; ?>
    </select>
    <textarea name="icon_svg" placeholder="Paste small SVG icon markup (optional)" style="height:90px"></textarea>
    <input name="description" placeholder="Short description">
    <button name="add">Add Platform</button>
  </form>
</div></div></body></html>
