<?php
include "config.php";

// Total News
$news_result = mysqli_query($con, "SELECT COUNT(*) as total FROM news");
$news_data = mysqli_fetch_assoc($news_result);
$total_news = $news_data['total'];

// Total Categories
$cat_result = mysqli_query($con, "SELECT COUNT(*) as total FROM category");
$cat_data = mysqli_fetch_assoc($cat_result);
$total_category = $cat_data['total'];

// Total Users
$user_result = mysqli_query($con, "SELECT COUNT(*) as total FROM admin");
$user_data = mysqli_fetch_assoc($user_result);
$total_users = $user_data['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin.css">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- 🔴 TOP NAVBAR -->
<div class="topbar">
  <h2>📰 News Admin</h2>
  <div class="admin-info">
    <i class="fa fa-user"></i> Admin
  </div>
</div>

<!-- 🔵 SIDEBAR -->
<div class="sidebar">
  <a href="dashbord.php"><i class="fa fa-chart-line"></i> Dashboard</a>

  <a href="add-news.php"><i class="fa fa-plus"></i> Add News</a>
  <a href="edit-news.php"><i class="fa fa-edit"></i> Edit News</a>

  <a href="add-category.php"><i class="fa fa-folder-plus"></i> Add Category</a>

  <a href="user.php"><i class="fa fa-users"></i> Users</a>
</div>

<!-- 🟢 MAIN CONTENT -->
<div class="main">

  <h1>Dashboard Overview</h1>

  <!-- 📊 CARDS -->
  <div class="cards">

    <div class="card">
      <i class="fa fa-newspaper icon"></i>
      <h3>Total News</h3>
      <p><?= $total_news ?></p>
    </div>

    <div class="card">
      <i class="fa fa-folder icon"></i>
      <h3>Categories</h3>
      <p><?= $total_category ?></p>
    </div>

    <div class="card">
      <i class="fa fa-users icon"></i>
      <h3>Users</h3>
      <p><?= $total_users ?></p>
    </div>

    <div class="card">
      <i class="fa fa-eye icon"></i>
      <h3>Views</h3>
      <p>1.2K</p>
    </div>

  </div>

  <!-- 📰 RECENT NEWS TABLE -->
  <div class="table-section">
    <h2>Recent News</h2>

    <table>
      <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Date</th>
        <th>Status</th>
      </tr>

      <?php
      $recent = mysqli_query($con, "SELECT * FROM news ORDER BY publish_date DESC LIMIT 5");

      while($row = mysqli_fetch_assoc($recent)) {
      ?>
      <tr>
        <td><?= $row['title'] ?></td>
        <td><?= $row['category'] ?></td>
        <td><?= $row['publish_date'] ?></td>
        <td>
          <span class="status active">Published</span>
        </td>
      </tr>
      <?php } ?>

    </table>
  </div>

</div>

</body>
</html>