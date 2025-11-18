<?php
if (isset($_POST['jam_kerja'], $_POST['golongan'])) {
    $jam_kerja = $_POST['jam_kerja'];
    $golongan = $_POST['golongan'];
    $upah_per_jam_lembur = 3000;
    $batas_normal = 48;
    $upah_normal_golongan = 0;
    $total_upah = 0;
    $jam_lembur = 0;

    switch ($golongan) {
        case 'A': $upah_normal_golongan = 4000; break;
        case 'B': $upah_normal_golongan = 5000; break;
        case 'C': $upah_normal_golongan = 6000; break;
        case 'D': $upah_normal_golongan = 7500; break;
        default: $upah_normal_golongan = 0; 
    }

    if ($jam_kerja > $batas_normal) {
        $jam_lembur = $jam_kerja - $batas_normal;
        $upah_normal = $batas_normal * $upah_normal_golongan;
        $upah_lembur = $jam_lembur * $upah_per_jam_lembur;
        $total_upah = $upah_normal + $upah_lembur;
    } else {
        $total_upah = $jam_kerja * $upah_normal_golongan;
    }

    echo "Golongan Karyawan: \n" . $golongan . "<br>";
    echo "Jumlah jam kerja: \n" . $jam_kerja . "\n jam<br>";
    echo "Jumlah jam lembur: \n" . $jam_lembur . "\n jam<br>";
    echo "Upah Normal per jam: \nRp " . number_format($upah_normal_golongan, 0, ',', '.') . "\n" ;
    echo "Total Upah yang diterima : \nRp " . number_format($total_upah, 0, ',', '.') ;
} else {
    echo "Silakan masukkan jam kerja dan pilih golongan.";
}
?>