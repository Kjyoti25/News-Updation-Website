<?php
include "../admin/config.php";

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

// Insert into admin table
$sql = "INSERT INTO admin (username, pass, role) 
        VALUES ('$username', '$password', '$role')";

if(mysqli_query($con, $sql)){
    echo "<script>
            alert('Signup successful!');
            window.location.href='login.php';
        </script>";
} else {
    echo "Error: " . mysqli_error($con);
}
?>