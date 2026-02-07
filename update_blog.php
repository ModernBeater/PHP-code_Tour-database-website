<?php
include 'db.php';
$id = $_POST['id'];
$title = $_POST['title'];
$author = $_POST['author'];
$content = $_POST['content'];

if ($_FILES['image']['name']) {
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    $imageQuery = ", image='$image'";
} else {
    $imageQuery = "";
}

mysqli_query($conn, "UPDATE blogs SET title='$title', author='$author', content='$content' $imageQuery WHERE id=$id");
header("Location: Blogsupload.php");
?>
