<?php
if (isset($_POST['jam_kerja'])) {
    $jam_kerja = $_POST['jam_kerja'];
    $upah_per_jam_normal = 2000;
    $upah_per_jam_lembur = 3000;
    $batas_normal = 48;
    $total_upah = 0;
    $jam_lembur = 0;

    if ($jam_kerja > $batas_normal) {
        $jam_lembur = $jam_kerja - $batas_normal;
        $upah_normal = $batas_normal * $upah_per_jam_normal;
        $upah_lembur = $jam_lembur * $upah_per_jam_lembur;
        $total_upah = $upah_normal + $upah_lembur;
    } else {
        $total_upah = $jam_kerja * $upah_per_jam_normal;
    }

    echo "Jumlah jam kerja: \n" . $jam_kerja . "\n jam<br>";
    echo "Jumlah jam lembur: \n" . $jam_lembur . "\n jam<br>";
    echo "Total Upah yang diterima: \nRp " . number_format($total_upah, 0, ',', '.');
} else {
    echo "Silakan masukkan jam kerja.";
}
?>