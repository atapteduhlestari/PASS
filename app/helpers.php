<?php
if (!function_exists('formatRupiah')) {
function formatRupiah($number)
{
return 'Rp ' . number_format($number, 0, ',', '.');
}
    function terbilang($number)
    {
        $formatter = new NumberFormatter('id', NumberFormatter::SPELLOUT);
        return strtoupper($formatter->format($number)) . ' RUPIAH';
    }
}