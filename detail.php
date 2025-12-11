<?php
include "config.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="CSS/style.css">
    <title><?= $post['title']; ?></title>
</head>
<body>

<nav class="navbar">
    <h2>MyBlog</h2>
</nav>

<div class="container-grid">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h3>Menu</h3>
        <a href="index.php">🏠 Beranda</a>
        <a href="create.php">✏️ Tambah Artikel</a>  
    </aside>

    <!-- Content -->
<main class="main-content">
    <h1><?= $post['title']; ?></h1>

    <table border="0" cellpadding="10">
        <tr>
            <td valign="top">
                <?php if ($post['image']) : ?>
                    <img src="uploads/<?= $post['image'] ?>" width="300">
                <?php endif; ?>
            </td>

            <td valign="top">
                <?= nl2br($post['content']); ?>
            </td>
        </tr>
    </table>
</main>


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
