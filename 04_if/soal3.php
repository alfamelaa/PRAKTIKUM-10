<!doctype html>
<html>
<head><meta charset="utf-8"><title>Hitung Upah per Golongan</title></head>
<body>
<h1>Hitung Upah Mingguan per Golongan</h1>

<form method="post">
  Jam kerja minggu ini:
  <input type="number" name="jam" min="0" step="1" required>
  &nbsp; Golongan:
  <select name="gol" required>
    <option value="A">A (Rp 4.000/jam)</option>
    <option value="B">B (Rp 5.000/jam)</option>
    <option value="C">C (Rp 6.000/jam)</option>
    <option value="D">D (Rp 7.500/jam)</option>
  </select>
  <input type="submit" value="Hitung">
</form>
<hr>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $jam = max(0, (int)$_POST['jam']);
  $gol = $_POST['gol'];

  // tarif normal per golongan
  $tarif = [
    'A' => 4000,
    'B' => 5000,
    'C' => 6000,
    'D' => 7500,
  ];
  $rateNormal = $tarif[$gol] ?? 0;
  $rateOt = 3000; // lembur tetap
  $batas = 48;

  $jamNormal = min($jam, $batas);
  $jamLembur = max(0, $jam - $batas);

  $gaji = ($jamNormal * $rateNormal) + ($jamLembur * $rateOt);

  echo "<p>Golongan: <strong>{$gol}</strong></p>";
  echo "<p>Jam normal: {$jamNormal} × Rp ".number_format($rateNormal,0,',','.')."</p>";
  echo "<p>Jam lembur: {$jamLembur} × Rp ".number_format($rateOt,0,',','.')."</p>";
  echo "<h3>Total upah: Rp ".number_format($gaji,0,',','.')."</h3>";
}
?>
</body>
</html>
