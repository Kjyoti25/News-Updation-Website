<!DOCTYPE html>
<html>
<head>
  <title>Add News</title>
  <link rel="stylesheet" href="admin.css">
<?php
include "config.php";
  ?>
</head>
<body>


<div class="topbar">
  <h2>📰 News Admin</h2>
  <div><i class="fa fa-user"></i> Admin</div>
</div>

<div class="sidebar">
  <a href="dashbord.php"><i class="fa fa-chart-line"></i> Dashboard</a>

  <!-- Manage News -->
  <a href="add-news.php"><i class="fa fa-plus"></i> Add News</a>
  <a href="edit-news.php"><i class="fa fa-edit"></i> Edit News</a>

  <!-- Category -->
  <a href="add-category.php"><i class="fa fa-folder-plus"></i> Add Category</a>
  <a href="edit-category.php"><i class="fa fa-folder"></i> Edit Category</a>

  <a href="user.php"><i class="fa fa-users"></i> Users</a>
</div>
<div class="main">
  <h1>Add News</h1>



<div class="news-form-box">
<form id="newsForm" action="add-newssubmit.php" method="POST" enctype="multipart/form-data">

  <div class="input-group">
    <label>Title</label>
    <input type="text" name="title" required>
  </div>

  <div class="input-group">
    <label>Content</label>
    <textarea name="content" required></textarea>
  </div>

  <div class="input-group">
  <label>Category</label>
  <select name="category" required>
    <option value="">Select Category</option>

    <?php
    $cat_query = mysqli_query($con, "SELECT * FROM category ORDER BY id DESC");

    while($cat = mysqli_fetch_assoc($cat_query)) {
    ?>

      <option value="<?= $cat['name'] ?>">
        <?= $cat['name'] ?>
      </option>

    <?php } ?>

  </select>
</div>

  <div class="input-group">
    <label>Author</label>
    <input type="text" name="author" required>
  </div>

  <div class="input-group">
    <label>Publish Date</label>
    <input type="date" name="publish_date" required>
  </div>

  <div class="input-group">
    <label>Image</label>
    <input type="file" name="image" required>
  </div>

  <button class="btn">Add News</button>
</form>
    
  </div>
</div>
<script src="admin.js"></script>

</body>
</html>
