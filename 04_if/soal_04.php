<?php
$angkaBln = date("n"); 
$tahun = date("Y"); 
$namaBln = "";
$jumlahHari = 0;


switch ($angkaBln) {
    case 1: $namaBln = "Januari"; $jumlahHari = 31; break;
    case 2:
        $namaBln = "Februari";
        if ((($tahun % 4 == 0) && ($tahun % 100 != 0)) || ($tahun % 400 == 0)) {
            $jumlahHari = 29;
        } else {
            $jumlahHari = 28;
        }
        break;
    case 3: $namaBln = "Maret"; $jumlahHari = 31; break;
    case 4: $namaBln = "April"; $jumlahHari = 30; break;
    case 5: $namaBln = "Mei"; $jumlahHari = 31; break;
    case 6: $namaBln = "Juni"; $jumlahHari = 30; break;
    case 7: $namaBln = "Juli"; $jumlahHari = 31; break;
    case 8: $namaBln = "Agustus"; $jumlahHari = 31; break;
    case 9: $namaBln = "September"; $jumlahHari = 30; break;
    case 10: $namaBln = "Oktober"; $jumlahHari = 31; break;
    case 11: $namaBln = "November"; $jumlahHari = 30; break;
    case 12: $namaBln = "Desember"; $jumlahHari = 31; break;
    default: $namaBln = "Bulan tidak valid"; $jumlahHari = 0;
}

echo "Bulan saat ini adalah \n" . $namaBln . "\n tahun \n" . $tahun . ".<br>";
echo "Jumlah hari dalam bulan \n" . $namaBln . "\n adalah \n" . $jumlahHari . "\n hari.";
?>