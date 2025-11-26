<?php include 'db.php'; session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Study Hub</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <div class="logo">📘</div>
      <div>
        <h1>Study Hub</h1>
        <small>All platforms — one place</small>
      </div>
    </div>

    <div class="controls">
      <input id="search" type="search" placeholder="Search platforms or categories...">
      <select id="catFilter"><option value="">All Categories</option>
        <?php $c_q=mysqli_query($conn,"SELECT * FROM categories ORDER BY name");
        while($c=mysqli_fetch_assoc($c_q)) echo "<option value='{$c['id']}'>".htmlspecialchars($c['name'])."</option>";
        ?>
      </select>

      <button id="themeToggle">🌙</button>

      <?php if(isset($_SESSION['user_id'])):
          $u_q = mysqli_query($conn,"SELECT name FROM users WHERE id=".intval($_SESSION['user_id'])." LIMIT 1");
          $u = mysqli_fetch_assoc($u_q);
      ?>
        <a class="btn" href="logout.php">Logout (<?php echo htmlspecialchars($u['name']);?>)</a>
      <?php else: ?>
        <a class="btn" href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </header>

  <main>
<div class="category-bar">
  <a href="category.php?id=1" class="cat-btn">JEE</a>
  <a href="category.php?id=2" class="cat-btn">NEET</a>
  <a href="category.php?id=3" class="cat-btn">School</a>
  <a href="category.php?id=4" class="cat-btn">Coding</a>
  <a href="category.php?id=5" class="cat-btn">General</a>
</div>

    <section class="grid" id="platformGrid">
      <?php
      $p_q = mysqli_query($conn, "SELECT p.*, c.name as category
        FROM platforms p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC");
      while($p = mysqli_fetch_assoc($p_q)):
      ?>
        <a class="card platform" data-name="<?php echo htmlspecialchars($p['name']);?>" data-cat="<?php echo intval($p['category_id']);?>" href="<?php echo htmlspecialchars($p['url']);?>" target="_blank">
          <div class="icon"><?php echo $p['icon_svg'] ?: '<svg width=\"48\" height=\"48\"><circle cx=\"24\" cy=\"24\" r=\"22\" fill=\"#ddd\"/></svg>'; ?></div>
          <div class="meta">
            <h3><?php echo htmlspecialchars($p['name']);?></h3>
            <p class="desc"><?php echo htmlspecialchars($p['description']);?></p>
            <small class="cat"><?php echo htmlspecialchars($p['category']);?></small>
          </div>
        </a>
      <?php endwhile; ?>
    </section>
  </main>

<script src="app.js"></script>
</body>
</html>
