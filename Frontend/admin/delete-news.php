<?php
include "config.php";

$id = $_GET['id'];

$sql = "DELETE FROM news WHERE id=$id";

if (mysqli_query($con, $sql)) {
    header("Location: edit-news.php");
} else {
    echo "Error: " . mysqli_error($con);
}
?>