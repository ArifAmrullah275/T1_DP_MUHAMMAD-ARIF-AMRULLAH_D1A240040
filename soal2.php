<?php
function luasPersegiPanjang($panjang, $lebar) {
    $luas = $panjang * $lebar;
    echo "Luas Persegi Panjang adalah:" ." ". $luas ." " . "cm"; //Output Luas Persegi Panjang adalah: 200 cm
}

// Menampilkan  hasil luas persegi panjang
$panjang = 10;
$lebar = 20;

luasPersegiPanjang($panjang, $lebar); 
?>