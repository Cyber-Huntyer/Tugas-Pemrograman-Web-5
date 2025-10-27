<html>
  <head>
    <title>Menghitung Saldo Akhir Tabungan dengan Bunga</title>
  </head>
  <body>
    <h1>Menghitung Saldo Akhir Tabungan Rofi</h1>
    <?php
    $saldoAwal = 1000000;
    $bunga = 0.0025;
    $bulan = 11;
    $saldoAkhir = $saldoAwal + ($saldoAwal * $bunga * $bulan);
    echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".$saldoAkhir. ",-";
    ?>
  </body>
</html>