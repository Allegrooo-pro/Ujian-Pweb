<?php
include "config.php";
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $title   = $_POST['title'];
    $content = $_POST['content'];

    $imgName = $post['image'];

    // Jika upload gambar baru
    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imgName);
    }

    mysqli_query($conn, "UPDATE posts SET title='$title', content='$content', image='$imgName' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="CSS/style.css">
    <title>Edit Artikel</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: flex-start; 
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 500px;
            padding: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Artikel</h2>

    <?php if ($post['image']) : ?>
        <img src="uploads/<?= $post['image'] ?>" class="thumbnail"><br><br>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        Judul:<br>
        <input type="text" name="title" value="<?= $post['title']; ?>"><br><br>

        Ganti Thumbnail (optional):<br>
        <input type="file" name="image"><br><br>

        Konten:<br>
        <textarea name="content" rows="8"><?= $post['content']; ?></textarea><br><br>

        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</div>

<script>
// DARK MODE
const toggle = document.getElementById("darkToggle");
const body = document.body;

// load mode
if (localStorage.getItem("mode") === "dark") {
    body.classList.add("dark");
    toggle.textContent = "☀️ Light Mode";
}

toggle.onclick = () => {
    body.classList.toggle("dark");

    if (body.classList.contains("dark")) {
        localStorage.setItem("mode", "dark");
        toggle.textContent = "☀️ Light Mode";
    } else {
        localStorage.setItem("mode", "light");
        toggle.textContent = "🌙 Dark Mode";
    }
};
</script>

</body>
</html>
