<?php
include "../admin/config.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>News Home</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom CSS -->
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

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="category.php">Category</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>



  <!-- Search
  <input type="text" id="search" class="form-control mb-4" placeholder="🔍 Search news..."> -->

  <!-- Main Container -->
<div class="container mt-4">

<!-- Search -->
<form method="GET">
<input 
type="text" 
name="search" 
class="form-control mb-4" 
placeholder="🔍 Search news..."
value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>"
>
</form>

<div class="row">

<!-- LEFT NEWS SECTION -->
<div class="col-md-8">

<?php

if(isset($_GET['search'])){
$search = mysqli_real_escape_string($con,$_GET['search']);

$sql = "SELECT * FROM news 
WHERE title LIKE '%$search%' 
OR content LIKE '%$search%' 
OR category LIKE '%$search%'
ORDER BY id DESC";

}else{
$sql = "SELECT * FROM news ORDER BY id DESC";
}

$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)) {
?>

<div class="card mb-4 shadow">
<img src="../admin/uploads/<?= $row['image'] ?>" 

class="card-img-top" 
style="height:250px; object-fit:cover;">

<div class="card-body">
<h5 class="card-title"><?= $row['title'] ?></h5>

<p>
<?= substr($row['content'], 0, 100) ?>...
</p>

<a href="news-details.php?id=<?= $row['id'] ?>" 
class="btn btn-danger">
Read More
</a>

</div>
</div>

<?php } } else { ?>

<h4>No News Found</h4>

<?php } ?>

</div>
    <!-- RIGHT SIDEBAR -->
    <div class="col-md-4">

      <div class="p-3 mb-3 bg-danger text-white fw-bold text-center">
        🔥 Trending News
      </div>

<?php
$trend = mysqli_query($con, "SELECT * FROM news ORDER BY id DESC LIMIT 4");
while($t = mysqli_fetch_assoc($trend)) {
?>

      <div class="card mb-3 shadow-sm p-2">
        <h6><?= $t['title'] ?></h6>
      </div>

<?php } ?>

    </div>

  </div>

</div>

</body>
</html>