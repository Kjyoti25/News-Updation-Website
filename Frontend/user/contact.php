<!DOCTYPE html>
<html>
<head>
<title>Contact</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fb;
    font-family: Arial, sans-serif;
}

/* ONLY Contact Section Styling */
.contact-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 30px;
}

/* Form Card */
.contact-card {
    background: #fff;
    width: 100%;
    max-width: 520px;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    border-top: 4px solid #dc3545;
}

/* Heading */
.contact-card h2 {
    font-weight: bold;
    color: #dc3545;
    text-align: center;
    margin-bottom: 20px;
}

/* Inputs */
.form-control {
    border-radius: 10px;
    padding: 10px 12px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

/* Focus effect */
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 8px rgba(13,110,253,0.2);
}

/* Textarea */
textarea.form-control {
    min-height: 130px;
    resize: none;
}

/* Button */
.btn-primary {
    width: 100%;
    border-radius: 10px;
    padding: 10px;
    font-weight: bold;
    background: linear-gradient(135deg, #0d6efd, #0a58ca);
    border: none;
    transition: 0.3s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(13,110,253,0.3);
}
</style>

</head>

<body>

<!-- Navbar (UNCHANGED) -->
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

<!-- ONLY CONTACT UI IMPROVED -->
<div class="container mt-4 contact-wrapper">

  <div class="contact-card">

    <h2>Contact Us</h2>

    <form action="contactsubmit.php" method="POST">

      <input class="form-control mb-3" name="name" placeholder="Name" required>

      <input class="form-control mb-3" name="email" placeholder="Email" required>

      <textarea class="form-control mb-3" name="enquiry" placeholder="Your message" required></textarea>

      <button class="btn btn-primary" type="submit">Send Message</button>

    </form>

  </div>

</div>

</body>
</html>