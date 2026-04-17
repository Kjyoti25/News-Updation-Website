<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage News</title>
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
  <a href="#"><i class="fa fa-newspaper"></i> Manage News</a>
  <a href="manage-category.html"><i class="fa fa-folder"></i> Categories</a>
  <a href="user.html"><i class="fa fa-users"></i> Users</a>
</div>

<!-- 🟢 MAIN -->
<div class="main">

  <h1>Add News</h1>

  <!-- 📝 FORM CARD -->
  <div class="news-form-box">
    <form class="form">

      <!-- TITLE -->
      <div class="input-group">
        <label>News Title</label>
        <input type="text" placeholder="Enter news title" required>
      </div>

      <!-- CONTENT -->
      <div class="input-group">
        <label>News Content</label>
        <textarea placeholder="Write news content..." required></textarea>
      </div>

      <!-- CATEGORY -->
      <div class="input-group">
        <label>Category</label>
        <select>
          <option>Politics</option>
          <option>Sports</option>
          <option>Technology</option>
          <option>Entertainment</option>
        </select>
      </div>

      <!-- IMAGE -->
      <div class="input-group">
        <label>Upload Image</label>
        <input type="file">
      </div>

      <!-- VIDEO -->
    <div class="input-group">
    <label>Upload Video</label>
    <input type="file" accept="video/*">
    </div>

      <!-- BUTTON -->
      <button type="submit" class="btn">➕ Add News</button>

    </form>
  </div>

</div>

</body>
</html>
