<?php
include "../admin/config.php";

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM news WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit News</title>
  <link rel="stylesheet" href="writer.css">
</head>

<body>

<!-- 🔴 TOPBAR -->
<div class="topbar">
  <h2>📰 News Admin</h2>
  <div><i class="fa fa-user"></i> Admin</div>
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
  <h1>Edit News</h1>

  <div class="news-form-box">

    <form action="update-news.php" method="POST">

      <input type="hidden" name="id" value="<?= $row['id'] ?>">

      <div class="input-group">
        <label>Title</label>
        <input type="text" name="title" value="<?= $row['title'] ?>" required>
      </div>

      <div class="input-group">
        <label>Category</label>
        <input type="text" name="category" value="<?= $row['category'] ?>" required>
      </div>

      <button class="btn">Update News</button>

    </form>

  </div>

</div>

</body>
</html>