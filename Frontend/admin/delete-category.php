<?php
include "config.php";

$id = $_GET['id'];

$sql = "DELETE FROM category WHERE id=$id";

if (mysqli_query($con, $sql)) {
    header("Location: add-category.php");
} else {
    echo "Error deleting: " . mysqli_error($con);
}
?>