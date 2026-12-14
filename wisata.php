<?php
// READ: menampilkan semua data wisata (ada pencarian dan halaman)
require 'assets/koneksi.php';
cek_login();
$data = $db->query("SELECT * FROM wisata ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$judul = 'Data Wisata';
$aksi = true;
require 'assets/header.php';
?>
<h3>Data Wisata</h3>
<div class="mb-3">
  <a class="btn btn-primary" href="form.php">Add Data</a>
  <a class="btn btn-info text-white" href="report.php">Report Data</a>
</div>
<div class="card p-3"><?php require 'assets/tabel.php'; ?></div>
<?php require 'assets/footer.php'; ?>
