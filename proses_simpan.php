<?php
include "koneksi.php";

$data_kompetensi = explode("|", $_POST['kompetensi']);
$kode = $data_kompetensi[0] ?? '';
$kompetensi = $data_kompetensi[1] ?? '';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tahun_angkatan = (int) $_POST['tahun_angkatan'];

$file_foto = basename($_FILES['file_foto']['name']);
$tmp = $_FILES['file_foto']['tmp_name'];

if (move_uploaded_file($tmp, "uploads/" . $file_foto)) {
    $file_foto = $file_foto;
    
    $simpandb = "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
              VALUES ('$kode', '$kompetensi', '$nis', '$nama', '$tahun_angkatan', '$file_foto')";

    if (mysqli_query($link, $simpandb)) {
        echo "Data sudah tersimpan.<br>";
    } else {
        echo "Gagal simpan: " . mysqli_error($link);
    }
} else {
    echo "Upload file gagal.";
}
?>