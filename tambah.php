<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $year = $_POST['year'];

    $cover = $_FILES['cover']['name'];
    $target = 'uploads/' . basename($cover);

    if (move_uploaded_file($_FILES['cover']['tmp_name'], $target)) {
        $sql = "INSERT INTO books (title, author, publisher, year, cover)
                VALUES ('$title', '$author', '$publisher', '$year', '$cover')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    } else {
        echo 'Upload gagal!';
    }
}
?>

<h2>Tambah Buku</h2>
<form method="POST" enctype="multipart/form-data">
  Judul: <input type="text" name="title" required><br>
  Penulis: <input type="text" name="author" required><br>
  Penerbit: <input type="text" name="publisher" required><br>
  Tahun: <input type="number" name="year" required><br>
  Cover: <input type="file" name="cover" required><br><br>
  <button type="submit" name="submit">Simpan</button>
</form>

<a href="index.php">Kembali</a>
