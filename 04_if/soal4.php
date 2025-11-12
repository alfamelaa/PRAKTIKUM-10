<!doctype html>
<html>
<head><meta charset="utf-8"><title>Jumlah Hari Bulan Ini</title></head>
<body>
<h1>Jumlah Hari Bulan Saat Ini</h1>
<?php
$bulan = (int)date('n'); // 1..12
$tahun = (int)date('Y');
$namaBulan = '';
$jumlahHari = 30; // default

// cek kabisat utk Februari
$kabisat = ($tahun % 400 === 0) || (($tahun % 4 === 0) && ($tahun % 100 !== 0));

switch ($bulan) {
  case 1:  $namaBulan = 'Januari';   $jumlahHari = 31; break;
  case 2:  $namaBulan = 'Februari';  $jumlahHari = $kabisat ? 29 : 28; break;
  case 3:  $namaBulan = 'Maret';     $jumlahHari = 31; break;
  case 4:  $namaBulan = 'April';     $jumlahHari = 30; break;
  case 5:  $namaBulan = 'Mei';       $jumlahHari = 31; break;
  case 6:  $namaBulan = 'Juni';      $jumlahHari = 30; break;
  case 7:  $namaBulan = 'Juli';      $jumlahHari = 31; break;
  case 8:  $namaBulan = 'Agustus';   $jumlahHari = 31; break;
  case 9:  $namaBulan = 'September'; $jumlahHari = 30; break;
  case 10: $namaBulan = 'Oktober';   $jumlahHari = 31; break;
  case 11: $namaBulan = 'November';  $jumlahHari = 30; break;
  case 12: $namaBulan = 'Desember';  $jumlahHari = 31; break;
  default: $namaBulan = 'Tidak diketahui';
}

echo "<p>Bulan sekarang: <strong>{$namaBulan} {$tahun}</strong></p>";
echo "<h3>Jumlah hari: {$jumlahHari} hari</h3>";
?>
</body>
</html>
