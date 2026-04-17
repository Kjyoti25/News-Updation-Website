<?php
include "../admin/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $author = $_POST['author'];
    $publish_date = $_POST['publish_date'];

    // Image upload
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    // 🔥 IMPORTANT: ADMIN UPLOADS FOLDER USE KARO
    $folder_path = "../admin/uploads/";
    $folder = $folder_path . $image_name;

    // Create folder if not exists
    if (!file_exists($folder_path)) {
        mkdir($folder_path, 0777, true);
    }

    // Move image
    if (move_uploaded_file($tmp_name, $folder)) {

        $sql = "INSERT INTO news (title, content, category, author, publish_date, image) 
                VALUES ('$title', '$content', '$category', '$author', '$publish_date', '$image_name')";

        if (mysqli_query($con, $sql)) {
            echo "<script>
            alert('News added successfully!');
            window.location.href='dashboard.php';
            </script>";
        } else {
            echo "❌ Database Error: " . mysqli_error($con);
        }

    } else {
        echo "❌ Image upload failed!";
    }
}
?>