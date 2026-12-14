<?php
// REPORT PDF semua data memakai library Dompdf
require 'assets/koneksi.php';
cek_login();
require 'dompdf/autoload.inc.php';

$data = $db->query("SELECT * FROM wisata ORDER BY id")->fetch_all(MYSQLI_ASSOC);
date_default_timezone_set('Asia/Jakarta');

ob_start(); ?>
<style>
  body { font-family: Helvetica, sans-serif; font-size: 11px; }
  h1 { margin: 0; color: #0d3b66; text-align: center; }
  p { text-align: center; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #555; padding: 6px; }
  th { background: #0d3b66; color: #fff; }
  img { width: 55px; height: 45px; }
</style>
<h1>RuteLibur</h1>
<p>Laporan Data Wisata - NIM 251011750057<br>Dicetak: <?= date('d-m-Y H:i') ?> WIB</p>
<table>
  <tr><th>No</th><th>Kode</th><th>Foto</th><th>Nama Destinasi</th><th>Lokasi</th><th>Kategori</th><th>Tiket</th><th>Pengunjung</th><th>Jam Buka</th></tr>
  <?php foreach ($data as $i => $d):
      // Gambar diubah ke base64 agar pasti tampil di PDF
      $path = 'uploads/' . $d['foto'];
      $src = is_file($path) ? 'data:' . mime_content_type($path) . ';base64,' . base64_encode(file_get_contents($path)) : ''; ?>
  <tr>
    <td><?= $i + 1 ?></td><td><?= kode($d['id']) ?></td>
    <td><?php if ($src): ?><img src="<?= $src ?>"><?php endif; ?></td>
    <td><?= e($d['nama']) ?></td><td><?= e($d['lokasi']) ?></td><td><?= e($d['kategori']) ?></td>
    <td><?= rupiah($d['harga_tiket']) ?></td><td><?= $d['pengunjung'] ?></td><td><?= e($d['jam_buka']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<p style="text-align:left">Total destinasi: <?= count($data) ?> | Total pengunjung: <?= array_sum(array_column($data, 'pengunjung')) ?></p>
<?php
$pdf = new Dompdf\Dompdf();
$pdf->loadHtml(ob_get_clean());
$pdf->setPaper('A4', 'landscape');
$pdf->render();
$pdf->stream('Laporan_RuteLibur.pdf', ['Attachment' => true]); // true = langsung diunduh
