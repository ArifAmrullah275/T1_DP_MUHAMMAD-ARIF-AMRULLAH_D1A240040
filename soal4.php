<?php
function faktorial($n) {
    // Basis: jika n adalah 0 atau 1, faktorialnya adalah 1 
    if ($n == 0 || $n == 1) {
        return 1;
    } else {
        // Rekursi: n * faktorial (n - 1)
        return $n * faktorial($n - 1);
    }
}

// Nilai Bilangan
$bilangan = 8;
echo "Faktorial dari $bilangan adalah: " . faktorial($bilangan); //Output Faktorial dari 8 adalah: 40320
?>