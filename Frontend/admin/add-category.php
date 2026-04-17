<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Categories</title>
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

<div class="sidebar">
  <a href="dashbord.php"><i class="fa fa-chart-line"></i> Dashboard</a>

  <!-- Manage News -->
  <a href="add-news.php"><i class="fa fa-plus"></i> Add News</a>
  <a href="edit-news.php"><i class="fa fa-edit"></i> Edit News</a>

  <!-- Category -->
  <a href="add-category.php"><i class="fa fa-folder-plus"></i> Add Category</a>
  <!-- <a href="edit-category.php"><i class="fa fa-folder"></i> Edit Category</a> -->

  <a href="user.php"><i class="fa fa-users"></i> Users</a>
</div>

<!-- 🟢 MAIN -->
<div class="main" style="margin-left:240px; padding:20px;">

  <h1 style="margin-bottom:20px;">Manage Categories</h1>

  <!-- ➕ ADD CATEGORY BOX -->
  <form action="categorysubmit.php" method="POST" style="margin-bottom:20px;">
    
    <input 
      type="text" 
      name="category_name" 
      placeholder="Enter category name" 
      required
      style="padding:8px; width:250px; border:1px solid #8aaf88; border-radius:4px;"
    >

    <button 
      type="submit"
      style="padding:8px 12px; background:#a3646d; color:white; border:none; border-radius:4px; cursor:pointer;"
    >
      Add
    </button>

  </form>


<ul style="list-style:none; padding:0;">

  <?php
  include "config.php";
  $sql = "SELECT * FROM category";
  $result = mysqli_query($con, $sql);

  while($row = mysqli_fetch_assoc($result)) {
  ?>

    <li style="background:#fff; margin-bottom:10px; padding:10px; border-radius:5px; display:flex; justify-content:space-between; align-items:center; border:1px solid #ddd;">

      <span><?= $row['name'] ?></span>

      <div>
        <a href="edit-category.php?id=<?= $row['id'] ?>">
          <button style="background:#007bff; color:white; border:none; padding:5px 10px; border-radius:3px;">
            Edit
          </button>
        </a>

        <a href="delete-category.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this category?')">
          <button style="background:#dc3545; color:white; border:none; padding:5px 10px; border-radius:3px;">
            Delete
          </button>
        </a>
      </div>

    </li>

  <?php } ?>

  </ul>

</div>
</body>
</html>