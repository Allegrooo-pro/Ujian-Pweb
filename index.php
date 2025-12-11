<?php
include "config.php";


// Search
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $filter = "";
if (isset($_GET['cat'])) {
    $cat = $_GET['cat'];
}
    $limit = 3; // tampil per halaman
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $start = ($page - 1) * $limit;
    $total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM posts $filter"));
    $pages = ceil($total / $limit);

    $result = mysqli_query($conn, "SELECT * FROM posts WHERE title LIKE '%$search%' ORDER BY id DESC LIMIT $start, $limit");
} else {
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
   <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <title>MyBlog</title>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <h2>MyNovel</h2>
    <button id="darkToggle">🌙 Dark Mode</button>
</nav>


<div class="container-grid">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h3>Menu</h3>
        <a href="index.php">🏠 Beranda</a>
        <a href="create.php">✏️ Tambah Artikel</a>
        
        <h3>Pencarian</h3>
        <form method="GET">
            <input type="text" name="search" placeholder="Cari artikel..." value="<?= $search ?>">
            <button type="submit" class="btn-search">Cari</button>
        </form>

    </aside>
    
    

    <!-- KONTEN UTAMA -->
    <main class="main-content">
        <h1>Novel Legendaris</h1>
        <hr>

        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <div class="card">
                <?php if ($row['image']) : ?>
                    <img src="uploads/<?= $row['image'] ?>" class="thumbnail">
                <?php endif; ?>

                <h2><?= $row['title']; ?></h2>
                <p><?= nl2br($row['content']); ?></p>

                <a href="detail.php?id=<?= $row['id']; ?>" class="readmore">Baca Selengkapnya →</a>
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus artikel?')">Delete</a>
            </div>
            <hr>
        <?php endwhile; ?>
    </main>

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
