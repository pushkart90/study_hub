<?php
include 'db.php';
session_start();

$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($cat_id <= 0) { header("Location: index.php"); exit; }

$c_q = mysqli_query($conn, "SELECT * FROM categories WHERE id=$cat_id LIMIT 1");
$category = mysqli_fetch_assoc($c_q);
if (!$category) { echo "Category not found."; exit; }

$p_q = mysqli_query($conn, "
  SELECT * FROM platforms 
  WHERE category_id=$cat_id
  ORDER BY created_at DESC
");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($category['name']); ?> Platforms</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
  <a class="btn" href="index.php">← Back</a>
  <h2><?php echo htmlspecialchars($category['name']); ?> Platforms</h2>
</header>

<main style="padding:28px">
  <section class="grid">
    <?php while($p = mysqli_fetch_assoc($p_q)): ?>
      <a class="card platform" href="<?php echo htmlspecialchars($p['url']); ?>" target="_blank">
        <div class="icon"><?php echo $p['icon_svg']; ?></div>
        <div class="meta">
          <h3><?php echo htmlspecialchars($p['name']); ?></h3>
          <p class="desc"><?php echo htmlspecialchars($p['description']); ?></p>
        </div>
      </a>
    <?php endwhile; ?>

    <?php if(mysqli_num_rows($p_q) == 0): ?>
      <p>No platforms available in this category.</p>
    <?php endif; ?>
  </section>
</main>

<script src="app.js"></script>
</body>
</html>
