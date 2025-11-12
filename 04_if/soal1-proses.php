<!doctype html>
<html>
<head><meta charset="utf-8"><title>Hasil Kabisat</title></head>
<body>
<h1>Hasil</h1>
<?php
$tahun = isset($_POST['tahun']) ? (int)$_POST['tahun'] : 0;

// aturan kabisat: habis dibagi 400 ATAU (habis dibagi 4 dan tidak habis dibagi 100)
$isKabisat = ($tahun % 400 === 0) || (($tahun % 4 === 0) && ($tahun % 100 !== 0));

echo "<p>Tahun <strong>{$tahun}</strong> ".($isKabisat ? "termasuk" : "tidak termasuk")." tahun kabisat.</p>";
?>
<p><a href="soal1-form.php">Cek lagi</a></p>
</body>
</html>
