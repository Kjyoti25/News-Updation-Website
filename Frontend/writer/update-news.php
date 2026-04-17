<?php
include "../admin/config.php";

$id = $_POST['id'];
$title = $_POST['title'];
$category = $_POST['category'];

$sql = "UPDATE news SET title='$title', category='$category' WHERE id=$id";

if (mysqli_query($con, $sql)) {
    echo "<script>
            alert('News updated successfully!');
            window.location.href='edit-news.php';
        </script>";
} else {
    echo "Error: " . mysqli_error($con);
}
?>