<?php
session_start();
include "../admin/config.php";
$username = $_POST['username'];
$password = $_POST['password'];

// Check only admin
$sql = "SELECT * FROM admin 
        WHERE username='$username' 
        AND role='editor'";

$result = mysqli_query($con, $sql);
if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);

    // Check password
    if($row['pass'] == $password){

        $_SESSION['admin'] = $username;

        echo "<script>
                alert('Login Successful!');
                window.location.href='dashboard.php';
                </script>";

    } else {
        echo "<script>
                alert('Incorrect Password!');
                window.location.href='login.php';
                </script>";
    }

} else {
    echo "<script>
            alert('editor not found!');
            window.location.href='login.php';
            </script>";
}
?>