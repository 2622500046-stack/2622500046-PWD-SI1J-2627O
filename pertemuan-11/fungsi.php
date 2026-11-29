<?php
// Mengamankan keluaran agar karakter HTML tidak dieksekusi oleh browser.
function bersihkan($teks)
{
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}
?>
