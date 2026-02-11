<?php
function sapaPengguna($nama) {
   function formatNama($nama) {
        return ucfirst(strtolower($nama));
   }

   echo "Halo, " . formatNama($nama) ." ". "Selamat datang didunia PHP yang sangat menyenangkan" ."!";
}

sapaPengguna("arif amrullah"); //Output Hallo, Arif amrullah !
?>