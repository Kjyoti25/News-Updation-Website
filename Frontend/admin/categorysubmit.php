<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['category_name'];

    $sql = "INSERT INTO category (name) VALUES ('$name')";

    if (mysqli_query($con, $sql)) {
        echo "<script>
                alert('Category added!');
                window.location.href='add-category.php';    
            </script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>