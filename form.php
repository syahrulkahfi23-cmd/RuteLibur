<?php
// CREATE dan UPDATE dalam satu form (jika ada ?id= berarti edit)
require 'assets/koneksi.php';
cek_login();

$id = (int) ($_GET['id'] ?? 0);
$d = ['nama'=>'', 'lokasi'=>'', 'kategori'=>'', 'harga_tiket'=>'', 'pengunjung'=>'', 'jam_buka'=>'', 'foto'=>''];
if ($id) {
    $q = $db->prepare("SELECT * FROM wisata WHERE id=?");
    $q->bind_param('i', $id);
    $q->execute();
    $d = $q->get_result()->fetch_assoc() ?: die('Data tidak ditemukan.');
}
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    foreach (['nama', 'lokasi', 'kategori', 'jam_buka'] as $f) $d[$f] = trim($_POST[$f] ?? '');
    $d['harga_tiket'] = (int) ($_POST['harga_tiket'] ?? 0);
    $d['pengunjung']  = (int) ($_POST['pengunjung'] ?? 0);
    $lama = $d['foto'];
    $file = $_FILES['foto'] ?? null;

    // Validasi isian
    if (!$d['nama'] || !$d['lokasi'] || !$d['jam_buka'] || !in_array($d['kategori'], $KATEGORI)) {
        $error = 'Semua kolom wajib diisi.';
    } elseif ($d['harga_tiket'] < 0 || $d['pengunjung'] < 0) {
        $error = 'Harga dan pengunjung tidak boleh negatif.';
    } elseif ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        // Validasi dan upload gambar (JPG/PNG, maksimal 2 MB)
        $info = $file['error'] === UPLOAD_ERR_OK ? getimagesize($file['tmp_name']) : false;
        $tipe = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];
        if (!$info || !isset($tipe[$info[2]]) || $file['size'] > 2 * 1024 * 1024) {
            $error = 'Foto harus JPG/PNG dengan ukuran maksimal 2 MB.';
        } else {
            $baru = uniqid('wisata_') . '.' . $tipe[$info[2]];
            if (move_uploaded_file($file['tmp_name'], 'uploads/' . $baru)) $d['foto'] = $baru;
            else $error = 'Gagal mengunggah foto.';
        }
    } elseif (!$id) {
        $error = 'Foto wajib diunggah.';
    }

    if (!$error) {
        $isi = [$d['nama'], $d['lokasi'], $d['kategori'], $d['harga_tiket'], $d['pengunjung'], $d['jam_buka'], $d['foto']];
        if ($id) {
            $q = $db->prepare("UPDATE wisata SET nama=?, lokasi=?, kategori=?, harga_tiket=?, pengunjung=?, jam_buka=?, foto=? WHERE id=?");
            $isi[] = $id;
            $q->bind_param('sssiissi', ...$isi);
        } else {
            $q = $db->prepare("INSERT INTO wisata (nama,lokasi,kategori,harga_tiket,pengunjung,jam_buka,foto) VALUES (?,?,?,?,?,?,?)");
            $q->bind_param('sssiiss', ...$isi);
        }
        $q->execute();
        // Hapus foto lama jika sudah diganti
        if ($lama && $lama !== $d['foto'] && is_file('uploads/' . $lama)) unlink('uploads/' . $lama);
        $_SESSION['pesan'] = $id ? 'Data berhasil diubah.' : 'Data berhasil ditambahkan.';
        header('Location: wisata.php');
        exit;
    }
}
$judul = $id ? 'Edit Data' : 'Tambah Data';
require 'assets/header.php';
?>
<h3><?= $judul ?> Wisata</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card p-4">
  <?= input_token() ?>
  <div class="row g-3">
    <?php foreach (['nama'=>['Nama Destinasi','text'], 'lokasi'=>['Lokasi','text'], 'harga_tiket'=>['Harga Tiket (Rp)','number'],
        'pengunjung'=>['Jumlah Pengunjung','number'], 'jam_buka'=>['Jam Buka (contoh: 08.00 - 17.00)','text']] as $n => [$label, $t]): ?>
    <div class="col-md-6">
      <label class="form-label" for="<?= $n ?>"><?= $label ?></label>
      <input class="form-control" id="<?= $n ?>" name="<?= $n ?>" type="<?= $t ?>" value="<?= e($d[$n]) ?>" <?= $t == 'number' ? 'min="0"' : 'maxlength="' . ($n == 'jam_buka' ? 30 : 100) . '"' ?> required>
    </div>
    <?php endforeach; ?>
    <div class="col-md-6">
      <label class="form-label" for="kategori">Kategori</label>
      <select class="form-select" id="kategori" name="kategori" required>
        <option value="">-- Pilih --</option>
        <?php foreach ($KATEGORI as $k): ?><option <?= $d['kategori'] == $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-12">
      <label class="form-label" for="foto">Upload Foto (JPG/PNG, maks. 2 MB)</label>
      <input class="form-control" id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png" <?= $id ? '' : 'required' ?>>
      <?php if ($d['foto']): ?><img class="foto mt-2" src="uploads/<?= e($d['foto']) ?>" alt="Foto saat ini"><?php endif; ?>
    </div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="wisata.php">Batal</a></div>
</form>
<?php require 'assets/footer.php'; ?>
