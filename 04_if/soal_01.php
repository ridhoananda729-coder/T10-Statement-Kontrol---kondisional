<?php
if (isset($_POST['tahun'])) {
    $tahun = $_POST['tahun'];

    if ((($tahun % 4 == 0) && ($tahun % 100 != 0)) || ($tahun % 400 == 0)) {
        $status = "\n adalah Tahun Kabisat.";
    } else {
        $status = "bukan Tahun Kabisat.";
    }

    echo "Tahun \n" . $tahun . $status;
} else {
    echo "Silakan masukkan tahun.";
}
?>