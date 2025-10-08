<?php
session_start();
if(!isset($_SESSION['mulai'])) {
    $_SESSION['mulai'] = time();
}
include '../includes/db_config.php';

if (isset($_SESSION['data_export']))
    $productResult = $_SESSION['data_export'];

// Define category names
$categoryNames = [
    1 => "Deposito", 2 => "Gaji", 3 => "Hibah", 4 => "Investasi", 5 => "Pengembalian Dana",
    6 => "Penjualan", 7 => "Penyewaan", 8 => "Tabungan", 9 => "Lainnya",
    10 => "Asuransi", 11 => "Belanja", 12 => "Elektronik", 13 => "Hiburan", 14 => "Kecantikan",
    15 => "Kesehatan", 16 => "Makanan", 17 => "Pendidikan", 18 => "Tagihan", 19 => "Transportasi", 20 => "Lainnya"
];

$filename = "Export_excel.xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

$isPrintHeader = false;
if (!empty($productResult)) {
    foreach ($productResult as $row) {
        $transType = $row['category_id'] <= 9 ? 'Pemasukan' : 'Pengeluaran';
        $categoryName = $categoryNames[$row['category_id']] ?? 'Lainnya';

        // Transform the row to match the required headers
        $transformedRow = [
            'Jenis transaksi' => $transType,
            'Jumlah' => $row['amount'],
            'Tanggal' => $row['transaction_date'],
            'Kategori' => $categoryName,
            'Deskripsi' => $row['description']
        ];

        if (!$isPrintHeader) {
            echo implode("\t", array_keys($transformedRow)) . "\n";
            $isPrintHeader = true;
        }
        echo implode("\t", array_values($transformedRow)) . "\n";
    }
}
exit();
