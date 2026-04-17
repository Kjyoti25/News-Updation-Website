<!DOCTYPE html>
<html>
<head>
    <title>Edit News</title>
    <link rel="stylesheet" href="writer.css">
    </head>
    <body>
    <div class="topbar">
    <h2>📰 News Admin</h2>
    <div><i class="fa fa-user"></i> Admin</div>
    </div>

    <div class="sidebar">
    <a href="dashbord.php"><i class="fa fa-chart-line"></i> Dashboard</a>

    <!-- Manage News -->
    <a href="add-news.php"><i class="fa fa-plus"></i> Add News</a>
    <a href="edit-news.php"><i class="fa fa-edit"></i> Edit News</a>

    <!-- Category -->
    <a href="add-category.php"><i class="fa fa-folder-plus"></i> Add Category</a>
    <!-- <a href="edit-category.php"><i class="fa fa-folder"></i> Edit Category</a> -->

    <a href="user.php"><i class="fa fa-users"></i> Users</a>
    </div>>

    <div class="main">
    <h1>Edit News</h1>

<?php
include "../admin/config.php";
?>

<table>
    <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Action</th>
    </tr>

<?php
$sql = "SELECT * FROM news";
$result = mysqli_query($con, $sql);

while($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?= $row['title'] ?></td>
        <td><?= $row['category'] ?></td>
        <td>
        <a href="edit-news-form.php?id=<?= $row['id'] ?>">
            <button>Edit</button>
        </a>

        <a href="delete-news.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this news?')">
            <button style="background:red; color:white;">Delete</button>
        </a>
        </td>
    </tr>
<?php } ?>
</table>
</div>

</body>
</html>
