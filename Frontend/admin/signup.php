<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link rel="stylesheet" href="admin.css">
    </head>
    <body class="login-body">

    <div class="login-box">
    <h2>Sign Up</h2>

    <form action="signup-submit.php" method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>

        <input type="password" name="password" placeholder="Enter Password" required>
        <input type="text" name ="role" placeholder="role" required>
        <!-- <select name="role" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="editor">Editor</option>
        </select> -->

        <button type="submit">Sign Up</button>
    </form>

    <p style="margin-top:10px;">
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>