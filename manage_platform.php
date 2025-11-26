<?php include '../db.php'; session_start();
if(!isset($_SESSION['admin_id'])) header("Location: login.php");
if(isset($_GET['del'])){ $id=intval($_GET['del']); mysqli_query($conn,"DELETE FROM platforms WHERE id=$id"); header("Location: manage_platforms.php"); exit;}
$q = mysqli_query($conn,"SELECT p.*, c.name AS cat FROM platforms p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage Platforms</title><meta name="viewport"content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../style.css"></head><body>
<div style="max-width:1000px;margin:40px auto"><div class="card">
  <h2>Manage Platforms</h2>
  <table style="width:100%;border-collapse:collapse"><tr><th>#</th><th>Name</th><th>Category</th><th>URL</th><th>Action</th></tr>
  <?php while($r=mysqli_fetch_assoc($q)){ ?>
    <tr style="border-top:1px solid #eee">
      <td><?php echo $r['id'];?></td>
      <td><?php echo htmlspecialchars($r['name']);?></td>
      <td><?php echo htmlspecialchars($r['cat']);?></td>
      <td><a href="<?php echo htmlspecialchars($r['url']);?>" target="_blank">Open</a></td>
      <td><a href="manage_platforms.php?del=<?php echo $r['id'];?>" onclick="return confirm('Delete?')">Delete</a></td>
    </tr>
  <?php } ?>
  </table>
</div></div></body></html>
