<?php include '../db.php'; session_start();
if(!isset($_SESSION['admin_id'])) header("Location: login.php");
if(isset($_POST['add'])){ $name=mysqli_real_escape_string($conn,$_POST['name']); mysqli_query($conn,"INSERT INTO categories (name) VALUES ('$name')"); }
if(isset($_GET['del'])){ $id=intval($_GET['del']); mysqli_query($conn,"DELETE FROM categories WHERE id=$id"); header("Location: manage_categories.php"); exit;}
$q = mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage Categories</title><meta name="viewport"content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../style.css"></head><body>
<div style="max-width:700px;margin:40px auto"><div class="card">
  <h2>Manage Categories</h2>
  <form method="post"><input name="name" placeholder="Category name" required><button name="add">Add</button></form>
  <ul>
  <?php while($c=mysqli_fetch_assoc($q)){ echo \"<li>\".htmlspecialchars($c['name']).\" <a href='manage_categories.php?del={$c['id']}' onclick='return confirm(\\\"Delete?\\\")'>Delete</a></li>\"; } ?>
  </ul>
</div></div></body></html>
