<?php
// install.php - Run once: http://localhost/study_hub/install.php
// After successful install, DELETE this file for security.

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'study_hub';

// connect to MySQL (no DB yet)
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("MySQL connect failed: " . mysqli_connect_error());
}

// create database if not exists and select it
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
mysqli_select_db($conn, $dbname);

// create tables
$sql_users = "
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  email VARCHAR(150) UNIQUE,
  password VARCHAR(255),
  is_admin TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

$sql_categories = "
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

$sql_platforms = "
CREATE TABLE IF NOT EXISTS platforms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT,
  name VARCHAR(200),
  url VARCHAR(500),
  icon_svg TEXT,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

mysqli_query($conn, $sql_users);
mysqli_query($conn, $sql_categories);
mysqli_query($conn, $sql_platforms);

// insert default categories
$categories = ['JEE','NEET','School','Coding','General'];
foreach ($categories as $cat) {
    $c = mysqli_real_escape_string($conn, $cat);
    mysqli_query($conn, "INSERT IGNORE INTO categories (name) VALUES ('{$c}')");
}

// prepare some simple SVG icons using HEREDOC (no escaping issues)
$svg_pw = <<<SVG
<svg viewBox="0 0 48 48" width="48" height="48" xmlns="http://www.w3.org/2000/svg">
  <circle cx="24" cy="24" r="22" fill="#6C63FF"/>
  <text x="24" y="30" font-size="12" font-family="Arial" text-anchor="middle" fill="#fff">PW</text>
</svg>
SVG;

$svg_un = <<<SVG
<svg viewBox="0 0 48 48" width="48" height="48" xmlns="http://www.w3.org/2000/svg">
  <rect rx="8" width="48" height="48" fill="#00B4FF"/>
  <text x="24" y="30" font-size="12" font-family="Arial" text-anchor="middle" fill="#fff">UN</text>
</svg>
SVG;

$svg_allen = <<<SVG
<svg viewBox="0 0 48 48" width="48" height="48" xmlns="http://www.w3.org/2000/svg">
  <rect rx="8" width="48" height="48" fill="#FF7A7A"/>
  <text x="24" y="30" font-size="12" font-family="Arial" text-anchor="middle" fill="#fff">ALL</text>
</svg>
SVG;

$svg_byjus = <<<SVG
<svg viewBox="0 0 48 48" width="48" height="48" xmlns="http://www.w3.org/2000/svg">
  <circle cx="24" cy="24" r="24" fill="#FFB400"/>
  <text x="24" y="30" font-size="12" font-family="Arial" text-anchor="middle" fill="#fff">BYJ</text>
</svg>
SVG;

$svg_khan = <<<SVG
<svg viewBox="0 0 48 48" width="48" height="48" xmlns="http://www.w3.org/2000/svg">
  <rect rx="8" width="48" height="48" fill="#0F9D58"/>
  <text x="24" y="30" font-size="12" font-family="Arial" text-anchor="middle" fill="#fff">KH</text>
</svg>
SVG;

// sample platforms data: categoryName, name, url, svg, description
$samples = [
    ['JEE', "Physics Wallah (PW)", "https://www.pw.live", $svg_pw, "PW - JEE coaching"],
    ['JEE', "Unacademy", "https://unacademy.com", $svg_un, "Unacademy courses"],
    ['NEET', "Allen Digital", "https://allen.in", $svg_allen, "Allen digital coaching"],
    ['School', "BYJU'S", "https://byjus.com", $svg_byjus, "BYJU'S school learning"],
    ['School', "Khan Academy", "https://khanacademy.org", $svg_khan, "Free lessons"],
];

foreach ($samples as $s) {
    $catName = mysqli_real_escape_string($conn, $s[0]);
    $res = mysqli_query($conn, "SELECT id FROM categories WHERE name='{$catName}' LIMIT 1");
    $row = mysqli_fetch_assoc($res);
    $catid = $row ? intval($row['id']) : null;
    if (!$catid) continue;

    $name = mysqli_real_escape_string($conn, $s[1]);
    $url  = mysqli_real_escape_string($conn, $s[2]);
    $icon = mysqli_real_escape_string($conn, $s[3]);
    $desc = mysqli_real_escape_string($conn, $s[4]);

    // insert if not exists
    $check = mysqli_query($conn, "SELECT id FROM platforms WHERE name='{$name}' AND url='{$url}' LIMIT 1");
    if (!mysqli_fetch_assoc($check)) {
        mysqli_query($conn, "INSERT INTO platforms (category_id,name,url,icon_svg,description) VALUES ({$catid},'{$name}','{$url}','{$icon}','{$desc}')");
    }
}

// create admin user if not exists
$admin_email = 'admin@hub.local';
$admin_pass_plain = 'admin123';
$admEsc = mysqli_real_escape_string($conn, $admin_email);
$exists = mysqli_query($conn, "SELECT id FROM users WHERE email='{$admEsc}' LIMIT 1");
if (!mysqli_fetch_assoc($exists)) {
    $hash = password_hash($admin_pass_plain, PASSWORD_DEFAULT);
    $hEsc = mysqli_real_escape_string($conn, $hash);
    mysqli_query($conn, "INSERT INTO users (name,email,password,is_admin) VALUES ('Administrator','{$admEsc}','{$hEsc}',1)");
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Install - Study Hub</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;padding:30px;background:#f6f9fc;color:#111} .box{max-width:720px;margin:0 auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 30px rgba(0,0,0,0.08)}</style>
</head>
<body>
  <div class="box">
    <h2>Install completed</h2>
    <p>Database and tables were created (if they did not exist).</p>
    <p>Admin account created (if it did not exist):</p>
    <ul>
      <li><strong>Email:</strong> <?php echo htmlspecialchars($admin_email); ?></li>
      <li><strong>Password:</strong> <?php echo htmlspecialchars($admin_pass_plain); ?></li>
    </ul>
    <p><strong>IMPORTANT:</strong> Delete <code>install.php</code> from the study_hub folder now for security.</p>
    <p><a href="index.php">Open Hub</a> | <a href="admin/login.php">Open Admin</a></p>
  </div>
</body>
</html>
