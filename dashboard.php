<?php include '../db.php'; session_start();
if(!isset($_SESSION['admin_id'])) header("Location: login.php");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Dashboard</title><meta name="viewport"content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../style.css"></head><body>
<div style="max-width:1100px;margin:40px auto">
  <div class="card" style="padding:18px;margin-bottom:18px">
    <h2>Admin Dashboard</h2>
    <a class="btn" href="add_platform.php">Add Platform</a>
    <a class="btn" href="manage_categories.php">Manage Categories</a>
    <a class="btn" href="manage_platforms.php">Manage Platforms</a>
    <a class="btn" href="../index.php">Open Hub</a>
    <a class="btn" href="logout.php">Logout</a>
  </div>
</div></body></html>
