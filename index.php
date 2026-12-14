<?php
// DASHBOARD: ringkasan data dan 5 destinasi terbaru
require 'assets/koneksi.php';
cek_login();

$r = $db->query("SELECT COUNT(*) total, COALESCE(SUM(pengunjung),0) pengunjung,
    COUNT(DISTINCT kategori) kategori, COALESCE(SUM(pengunjung < 100),0) sepi FROM wisata")->fetch_assoc();
$data = $db->query("SELECT * FROM wisata ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$kartu = [
    ['Total Destinasi', $r['total'], 'primary', 'map'],
    ['Total Pengunjung', $r['pengunjung'], 'success', 'people'],
    ['Total Kategori', $r['kategori'], 'info', 'tags'],
    ['Sepi Pengunjung (< 100)', $r['sepi'], 'warning', 'exclamation-triangle'],
];
$judul = 'Dashboard';
$aksi = false;
require 'assets/header.php';
?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <div>
    <h3>Dashboard RuteLibur</h3>
    <p class="text-muted mb-0">Ringkasan pengelolaan Data Wisata (NIM Digit Terakhir 7).</p>
  </div>
  <div>
    <a class="btn btn-primary" href="form.php"><i class="bi bi-plus-circle"></i> Add Data</a>
    <a class="btn btn-info text-white" href="report.php"><i class="bi bi-file-earmark-pdf"></i> Report Data</a>
  </div>
</div>
<div class="row g-3 mb-4">
  <?php foreach ($kartu as [$label, $nilai, $warna, $ikon]): ?>
  <div class="col-sm-6 col-xl-3">
    <div class="kartu border-<?= $warna ?>">
      <div><small><?= $label ?></small><b><?= $nilai ?></b></div>
      <i class="bi bi-<?= $ikon ?> text-<?= $warna ?>"></i>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<div class="card p-3">
  <div class="d-flex justify-content-between mb-2">
    <h5><i class="bi bi-clock"></i> Destinasi Terbaru Ditambahkan</h5>
    <a class="btn btn-outline-primary btn-sm" href="wisata.php">Lihat Semua Data</a>
  </div>
  <?php require 'assets/tabel.php'; ?>
</div>
<?php require 'assets/footer.php'; ?>
