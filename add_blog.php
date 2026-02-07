<form method="POST" enctype="multipart/form-data" action="save_blog.php">
    <input type="text" name="title" placeholder="Blog Title" required><br>
    <input type="text" name="author" placeholder="Author" required><br>
    <textarea name="content" placeholder="Blog Content" required></textarea><br>
    <input type="file" name="image" required><br>
    <button type="submit">Add Blog</button>
</form>
