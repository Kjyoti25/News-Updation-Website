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

<!-- ⚫ SIDEBAR -->
<div class="sidebar">
  <a href="dashboard.html"><i class="fa fa-chart-line"></i> Dashboard</a>
  <a href="manage-news.html"><i class="fa fa-newspaper"></i> Manage News</a>
  <a href="#"><i class="fa fa-folder"></i> Categories</a>
  <a href="user.html"><i class="fa fa-users"></i> Users</a>
</div>

<!-- 🟢 MAIN -->
<div class="main">

  <h1>Manage Categories</h1>

  <!-- ➕ ADD CATEGORY BOX -->
  <div class="category-box">
    <input type="text" id="categoryInput" placeholder="Enter category name">
    <button onclick="addCategory()">Add Category</button>
  </div>

  <!-- 📂 CATEGORY LIST -->
  <div class="category-list">
    <h2>All Categories</h2>

    <ul id="categoryList">
      <li>
        Politics 
        <button onclick="deleteItem(this)">Delete</button>
      </li>
      <li>
        Sports 
        <button onclick="deleteItem(this)">Delete</button>
      </li>
      <li>
        Technology 
        <button onclick="deleteItem(this)">Delete</button>
      </li>
    </ul>

  </div>

</div>

<script src="admin.js"></script>
</body>
</html>
