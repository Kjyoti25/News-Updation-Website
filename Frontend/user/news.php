<!DOCTYPE html>
<html>
<head>
<title>News Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="user.css">

</head>

<body>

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

<div class="container mt-4">

<h1 class="text-center mb-4">📰 Latest News Details</h1>

<div class="row">

<!-- LEFT SIDE NEWS -->
<div class="col-md-8">

<!-- TECHNOLOGY -->
<div class="card mb-4 shadow">
<img src="../../images/tech2.jpg" class="card-img-top">
<div class="card-body">
<h4>Technology News</h4>
<p>Latest updates in AI, software, and modern technology trends.</p>
</div>
</div>

<!-- SPORTS -->
<div class="card mb-4 shadow">
<img src="../../images/sports4.jpg" class="card-img-top">
<div class="card-body">
<h4>Sports News</h4>
<p>Cricket matches, IPL highlights and live sports updates.</p>
</div>
</div>

<!-- POLITICS -->
<div class="card mb-4 shadow">
<img src="../../images/politics1.jpg" class="card-img-top">
<div class="card-body">
<h4>Politics News</h4>
<p>Government policies, elections and political updates.</p>
</div>
</div>

<!-- ENTERTAINMENT -->
<div class="card mb-4 shadow">
<img src="img/entertainment3.jpg" class="card-img-top">
<div class="card-body">
<h4>Entertainment News</h4>
<p>Bollywood, movies, celebrity and OTT updates.</p>
</div>
</div>

</div>

<!-- RIGHT SIDE COMMENT -->
<div class="col-md-4">

<div class="card p-3 shadow">
<h5>💬 Leave a Comment</h5>

<textarea class="form-control mb-2" placeholder="Write your comment..."></textarea>
<button class="btn btn-primary">Post</button>

</div>

<div class="mt-4 p-3 bg-danger text-white text-center">
🔥 Trending News
</div>

<div class="card p-2 mt-2">IPL Final Match</div>
<div class="card p-2 mt-2">AI New Launch</div>
<div class="card p-2 mt-2">Election Results</div>

</div>

</div>

</div>

</body>
</html>
