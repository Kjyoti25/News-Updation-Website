<?php
include "config.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Users</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<!-- 🔴 TOPBAR -->
<div class="topbar">
  <h2>📰 News Admin</h2>
  <div>Admin</div>
</div>

<!-- 🔵 SIDEBAR -->
<div class="sidebar">
  <a href="dashbord.php">Dashboard</a>

  <a href="add-news.php">Add News</a>
  <a href="edit-news.php">Edit News</a>

  <a href="add-category.php">Add Category</a>

  <a href="user.php">Users</a>
</div>

<!-- 🟢 MAIN -->
<div class="main">
  <h1>Users</h1>

  <table border="1" cellpadding="10">
    <tr>
      <th>Name</th>
      <th>Role</th>
    </tr>

    <?php
    $sql = "SELECT * FROM admin";
    $result = mysqli_query($con, $sql);

    while($row = mysqli_fetch_assoc($result)) {
    ?>
      <tr>
        <td><?= $row['username'] ?></td>
        <td><?= $row['role'] ?></td>
      </tr>
    <?php } ?>

  </table>
</div>

</body>
</html>