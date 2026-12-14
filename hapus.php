<?php
// DELETE: hapus data beserta file fotonya
require 'assets/koneksi.php';
cek_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: wisata.php'); exit; }
cek_token();
$id = (int) ($_POST['id'] ?? 0);

$q = $db->prepare("SELECT foto FROM wisata WHERE id=?");
$q->bind_param('i', $id);
$q->execute();
$d = $q->get_result()->fetch_assoc();

if ($d) {
    $q = $db->prepare("DELETE FROM wisata WHERE id=?");
    $q->bind_param('i', $id);
    $q->execute();
    if (is_file('uploads/' . $d['foto'])) unlink('uploads/' . $d['foto']);
    $_SESSION['pesan'] = 'Data berhasil dihapus.';
}
header('Location: wisata.php');
