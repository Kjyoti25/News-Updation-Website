<?php
include "../admin/config.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Category</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="user.css">

</head>

<body>

<!-- Topbar -->
<div class="bg-dark text-white text-center p-2">
  🔥 Breaking News: Stay Updated with Latest Headlines
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow">
  <div class="container">
    <a class="navbar-brand fw-bold text-danger" href="#">NewsPortal</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="category.php">Category</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Category Section -->
<div class="container">

<?php
$cat_query = mysqli_query($con, "SELECT * FROM category");

while($cat = mysqli_fetch_assoc($cat_query)) {

$cat_name = $cat['name'];
?>

<h2 class="mb-3 mt-4">Category: <?= $cat_name ?></h2>

<?php
$news_query = mysqli_query($con, "
SELECT * FROM news 
WHERE LOWER(category) LIKE LOWER('%$cat_name%')
ORDER BY id DESC
");

while($row = mysqli_fetch_assoc($news_query)) {
?>

<div class="row mb-4 align-items-center border rounded p-3 news-row <?= $reverse ?>">

  <!-- IMAGE SIDE -->
  <div class="col-md-4 text-center">
    <img src="../admin/uploads/<?= $row['image'] ?>" 
        class="news-img">

    <h6 class="mt-2 text-primary"><?= $cat_name ?></h6>
  </div>

  <!-- CONTENT SIDE -->
  <div class="col-md-8 text-center">
    <h4 class="news-title"><?= $row['title'] ?></h4>

    <p class="news-content">
      <?= substr($row['content'], 0, 250) ?>...
    </p>

    <a href="news-details.php?id=<?= $row['id'] ?>" class="btn btn-danger">
      Read More
    </a>
  </div>

</div>

<?php } } ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>