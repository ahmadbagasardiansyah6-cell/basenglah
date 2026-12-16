<?php 
function hitungTotalBayar($total, $isMember, 
$kodeVoucher) 
{ 
    if ($total <= 0) {                       // keputusan 1 
        return -3; 
    } 
    $diskon = 0; 
    if ($total >= 500000) {                  // keputusan 2 
        $diskon = 20; 
    } 
    if ($isMember) {                         // keputusan 3 
        $diskon = $diskon + 5; 
    } 
    if ($kodeVoucher == "HEMAT10") {         // keputusan 4
        $diskon = $diskon + 10; 
    } 
    return $total - ($total * $diskon / 100); 
} 