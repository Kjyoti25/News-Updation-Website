<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="user.css">
    </head>
    <body class="login-body">

    <div class="login-box">
    <h2>Admin Login</h2>
    <form action="login-submit.php" method="POST">
        <input type="text" placeholder="Username" name="username" value="" required>
        <input type="password" placeholder="Password" name="password" value="" required>
        <button type="submit">Login</button>
    </form>
    <p style="margin-top:10px;">
        Don't have an account?
        <a href="signup.php">Sign Up</a>
    </p>
    </div>
</body>
</html>
