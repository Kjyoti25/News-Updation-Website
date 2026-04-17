<?php
include "../admin/config.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $enquiry = mysqli_real_escape_string($con, $_POST['enquiry']);

    $query = "INSERT INTO contact (name, email, enquiry) 
                VALUES ('$name', '$email', '$enquiry')";

    $result = mysqli_query($con, $query);

    if($result) {
        echo "<script>
                alert('Message sent successfully!');
                window.location.href='contact.php';
                </script>";
    } else {
        echo "<script>
                alert('Something went wrong!');
                window.location.href='contact.php';
                </script>";
    }
}
?>