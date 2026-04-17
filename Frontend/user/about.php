<!DOCTYPE html>
<html>
<head>
<title>About</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="user.css">
<style>
body {
    background: #f8f9fa;
    font-family: Arial, sans-serif;
}

/* Navbar */
/* .navbar-brand {
    font-size: 22px;
    letter-spacing: 1px;
} */

/* About Section */
.about-box {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

/* Heading */
h2 {
    font-weight: bold;
    color: #dc3545;
}

/* Section Titles */
h5 {
    margin-top: 20px;
    font-weight: bold;
}

/* Feature Cards */
.feature-box {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    transition: 0.3s;
    height: 100%;
}

.feature-box:hover {
    transform: translateY(-5px);
}

/* Feature Title */
.feature-title {
    font-weight: bold;
    color: #0d6efd;
}

p {
    color: #555;
    line-height: 1.7;
}
</style>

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

<!-- About Content -->
<div class="container mt-5">

<div class="about-box">

<h2>About Us</h2>

<p>
Welcome to our News Portal. We are dedicated to delivering fast, reliable, and easy-to-understand news from around the world.
Our goal is to keep users informed without confusion or unnecessary complexity.
</p>

<p>
We cover multiple categories such as Politics, Sports, Technology, and Entertainment so every reader finds content that matches their interest.
</p>

<h5>Why Choose Us?</h5>

<div class="row mt-3 g-3">

<div class="col-md-6">
<div class="feature-box">
<div class="feature-title">1. Fast & Updated News</div>
<p>We deliver breaking news quickly so users never miss important updates.</p>
</div>
</div>

<div class="col-md-6">
<div class="feature-box">
<div class="feature-title">2. Simple & Easy Language</div>
<p>Our content is written in simple language for better understanding.</p>
</div>
</div>

<div class="col-md-6">
<div class="feature-box">
<div class="feature-title">3. Multiple Categories</div>
<p>Users can explore Politics, Sports, Tech, and Entertainment in one place.</p>
</div>
</div>

<div class="col-md-6">
<div class="feature-box">
<div class="feature-title">4. Trusted Content</div>
<p>We focus on verified and reliable information only.</p>
</div>
</div>

<div class="col-md-12">
<div class="feature-box">
<div class="feature-title">5. Editor Friendly Dashboard</div>
<p>Editors can easily add, update, and manage news efficiently using our simple backend system.</p>
</div>
</div>

</div>

</div>

</div>

</body>
</html>