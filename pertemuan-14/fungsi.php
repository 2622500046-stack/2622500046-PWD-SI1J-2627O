<?php
// Mengamankan keluaran HTML.
function bersihkan($teks)
{
    return htmlspecialchars((string)($teks ?? ""), ENT_QUOTES, "UTF-8");
}
