<?php
include 'db.php';
$id = $_GET['id'];

// Ambil data lama
$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $year = $_POST['year'];

    if ($_FILES['cover']['name']) {
        $cover = $_FILES['cover']['name'];
        $target = 'uploads/' . basename($cover);
        move_uploaded_file($_FILES['cover']['tmp_name'], $target);

        if (file_exists('uploads/' . $row['cover'])) {
            unlink('uploads/' . $row['cover']);
        }
    } else {
        $cover = $row['cover'];
    }

    $sql = "UPDATE books SET 
            title='$title', author='$author', publisher='$publisher', year='$year', cover='$cover' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>

<h2>Edit Buku</h2>
<form method="POST" enctype="multipart/form-data">
  Judul: <input type="text" name="title" value="<?php echo $row['title']; ?>" required><br>
  Penulis: <input type="text" name="author" value="<?php echo $row['author']; ?>" required><br>
  Penerbit: <input type="text" name="publisher" value="<?php echo $row['publisher']; ?>" required><br>
  Tahun: <input type="number" name="year" value="<?php echo $row['year']; ?>" required><br>
  Cover Baru: <input type="file" name="cover"><br>
  <img src="uploads/<?php echo $row['cover']; ?>" width="100"><br><br>
  <button type="submit" name="submit">Update</button>
</form>

<a href="index.php">Kembali</a>
