<?php
include "config.php";

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM category WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Category</title>
  <link rel="stylesheet" href="admin.css">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

  <h1>Edit Category</h1>

  <!-- ✏️ EDIT FORM -->
  <div class="category-box">

    <form action="update-category.php" method="POST">

      <input type="hidden" name="id" value="<?= $row['id'] ?>">

      <input type="text" name="name" value="<?= $row['name'] ?>" required>

      <button type="submit">Update Category</button>

    </form>

  </div>

</div>

</body>
</html>