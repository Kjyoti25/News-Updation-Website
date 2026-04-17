<?php
include "config.php";

$id = $_POST['id'];
$name = $_POST['name'];

$sql = "UPDATE category SET name='$name' WHERE id=$id";

if (mysqli_query($con, $sql)) {
    echo "<script>
            alert('Category updated!');
            window.location.href='add-category.php';
        </script>";
} else {
    echo "Error: " . mysqli_error($con);
}
?>