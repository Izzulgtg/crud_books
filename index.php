<?php
include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$countSql = "SELECT COUNT(*) AS total FROM books WHERE title LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

$sql = "SELECT * FROM books WHERE title LIKE '%$search%' ORDER BY id DESC LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<h2> Data Buku</h2>

<form method="GET">
  <input type="text" name="search" placeholder="Cari berdasarkan judul..." value="<?php echo $search; ?>">
  <button type="submit">Cari</button>
</form>

<a href="tambah.php">+ Tambah Buku</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Judul</th>
  <th>Penulis</th>
  <th>Penerbit</th>
  <th>Tahun</th>
  <th>Cover</th>
  <th>Aksi</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['title']; ?></td>
  <td><?php echo $row['author']; ?></td>
  <td><?php echo $row['publisher']; ?></td>
  <td><?php echo $row['year']; ?></td>
  <td><img src="uploads/<?php echo $row['cover']; ?>" width="80"></td>
  <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
  </td>
</tr>
<?php } ?>
</table>

<br>
<?php for ($i = 1; $i <= $pages; $i++) { ?>
  <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">[<?php echo $i; ?>]</a>
<?php } ?>
