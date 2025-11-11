<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (file_exists('uploads/' . $row['cover'])) {
    unlink('uploads/' . $row['cover']);
}

mysqli_query($conn, "DELETE FROM books WHERE id=$id");

header('Location: index.php');
?>
