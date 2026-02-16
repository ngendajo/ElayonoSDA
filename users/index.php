<?php
session_start();
include 'includes/db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Elayono Dashboard</title>
  <link rel="icon" href="../images/sdalogo.png" type="image/x-icon">
  <link rel="stylesheet" href="style.css">
  
</head>
<body>
<div class="sidebar">
  <h2>Ibikubiyemo</h2>
  <a href="index.php?page=dashboard">Urupapuro Nyamukuru</a>
  <a href="index.php?page=users">Abizera</a>
  <a href="index.php?page=elders">Kwandika abizera benshi</a>
  <a href="index.php?page=sliders">Amashusho Anyerera</a>
  <a href="index.php?page=messages">Ubutumwa</a>
  <a href="index.php?page=departments">Ibyiciro</a>
  <a href="index.php?page=news">Amatangazo</a>
  <a href="index.php?page=books">Ibitabo</a>
  <a href="index.php?page=letters">Amabaruwa</a>
  <a href="index.php?page=ssl">Amasomo ya SS</a>
  <a href="logout.php">Sohoka</a>
</div>

  <div class="main">
    <h1 style="text-align: center;">Urakaza neza, <?php echo $_SESSION['names']; ?> (<?php echo $_SESSION['user_type']; ?>)</h1>
    <div class="content">
      <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

        $allowed_pages = [
          'dashboard', 'users', 'elders', 'sliders',
          'messages', 'departments', 'news', 'books', 'letters','ssl'
        ];

        if (in_array($page, $allowed_pages)) {
          include "$page.php";
        } else {
          echo "<h1>Page not found</h1>";
        }
      ?>
    </div>
  </div>

</div>
</body>
</html>
