<?php include "config.php"; ?>

<?php
if (isset($_POST['submit'])) {
    $title   = $_POST['title'];
    $content = $_POST['content'];

    // Upload file
    $imgName = null;
    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imgName);
    }

    mysqli_query($conn, "INSERT INTO posts (title, content, image) VALUES ('$title', '$content', '$imgName')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="CSS/style.css">
    <title>Tambah Artikel</title>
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
    <h2>Tambah Artikel</h2>
    <form method="POST" enctype="multipart/form-data">
        Judul:<br>
        <input type="text" name="title" required><br><br>

        Thumbnail:<br>
        <input type="file" name="image"><br><br>

        Konten:<br>
        <textarea name="content" rows="8" required></textarea><br><br>

        <button type="submit" name="submit">Simpan</button>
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

