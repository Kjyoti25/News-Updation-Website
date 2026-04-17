<?php
include "../admin/config.php";

$id = $_GET['id'];

$sql = "SELECT * FROM news WHERE id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $row['title'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>

    <div class="container mt-4">

    <h2><?= $row['title'] ?></h2>

    <img src="../admin/uploads/<?= $row['image'] ?>" 
        class="img-fluid mb-3"
        style="width:100%; max-height:400px; object-fit:cover;">

    <p><?= $row['content'] ?></p>
    <h2><?=$row['publish_date']?></h2>
    <h2><?=$row['author']?></h2>
    <a href="index.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>