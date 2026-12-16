<?php

require_once 'Diskon_701240031.php';

$testCases = [
    [
        'id' => 'TC-01',
        'total' => 0,
        'isMember' => false,
        'kodeVoucher' => '',
        'path' => 'Path 1 (Total <= 0)',
        'expected' => -1,
    ],
    [
        'id' => 'TC-02',
        'total' => 200000,
        'isMember' => false,
        'kodeVoucher' => '',
        'path' => 'Path 2 (Total > 0, < 500rb, non-member, tanpa voucher)',
        'expected' => 200000,
    ],
    [
        'id' => 'TC-03',
        'total' => 200000,
        'isMember' => true,
        'kodeVoucher' => '',
        'path' => 'Path 3 (Total > 0, < 500rb, member, tanpa voucher)',
        'expected' => 190000,
    ],
    [
        'id' => 'TC-04',
        'total' => 200000,
        'isMember' => false,
        'kodeVoucher' => 'HEMAT10',
        'path' => 'Path 4 (Total > 0, < 500rb, non-member, voucher HEMAT10)',
        'expected' => 180000,
    ],
    [
        'id' => 'TC-05',
        'total' => 600000,
        'isMember' => true,
        'kodeVoucher' => 'HEMAT10',
        'path' => 'Path 5 (Total >= 500rb, member, voucher HEMAT10 -> diskon 25%)',
        'expected' => 450000,
    ],
];

$lulus = 0;
$gagal = 0;

if (PHP_SAPI !== 'cli') {
    echo "<pre>";
}

echo "=== HASIL PENGUJIAN FUNGSI hitungTotalBayar ===\n\n";

foreach ($testCases as $tc) {
    $actual = hitungTotalBayar($tc['total'], $tc['isMember'], $tc['kodeVoucher']);

    $isPass = abs($actual - $tc['expected']) < 0.0001;

    if ($isPass) {
        $lulus++;
        $status = 'LULUS';
    } else {
        $gagal++;
        $status = 'GAGAL';
    }

    $totalLabel    = str_pad((string) $tc['total'], 6, ' ', STR_PAD_RIGHT);
    $memberLabel   = str_pad($tc['isMember'] ? 'true' : 'false', 5, ' ', STR_PAD_RIGHT);
    $voucherLabel  = str_pad($tc['kodeVoucher'] !== '' ? $tc['kodeVoucher'] : '-', 7, ' ', STR_PAD_RIGHT);
    $expectedLabel = str_pad((string) $tc['expected'], 6, ' ', STR_PAD_LEFT);
    $actualLabel   = str_pad((string) $actual, 6, ' ', STR_PAD_LEFT);

    echo sprintf(
        "[%s] %s | Input: (total=%s, member=%s, voucher=%s) | Expected: %s | Actual: %s | %s\n",
        $status,
        $tc['id'],
        $totalLabel,
        $memberLabel,
        $voucherLabel,
        $expectedLabel,
        $actualLabel,
        $tc['path']
    );
}

echo "\nRingkasan: Total = " . count($testCases) . " | LULUS = {$lulus} | GAGAL = {$gagal}\n";

if (PHP_SAPI !== 'cli') {
    echo "</pre>";
}