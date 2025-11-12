<!doctype html>
<html>
<head><meta charset="utf-8"><title>Hitung Upah Mingguan</title></head>
<body>
<h1>Hitung Upah Mingguan (Honorer)</h1>

<form method="post">
  Jumlah jam kerja minggu ini: <input type="number" name="jam" min="0" step="1" required>
  <input type="submit" value="Hitung">
</form>
<hr>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $jam = max(0, (int)$_POST['jam']);
  $rate = 2000;       // normal
  $rateOt = 3000;     // lembur
  $batas = 48;

  $jamNormal = min($jam, $batas);
  $jamLembur = max(0, $jam - $batas);

  $gaji = ($jamNormal * $rate) + ($jamLembur * $rateOt);

  echo "<p>Jam normal: {$jamNormal} jam × Rp ".number_format($rate,0,',','.')."</p>";
  echo "<p>Jam lembur: {$jamLembur} jam × Rp ".number_format($rateOt,0,',','.')."</p>";
  echo "<h3>Total upah: Rp ".number_format($gaji,0,',','.')."</h3>";
}
?>
</body>
</html>
