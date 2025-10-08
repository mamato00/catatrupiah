<?php
    if(!isset($_SESSION['mulai'])) {
        session_start();
        $_SESSION['mulai'] = time();
    }
    include '../includes/db_config.php';

    $user_id = $_SESSION['user_id'];
    $params = [$user_id];

    $sql = "SELECT * FROM transactions WHERE user_id = ?";

    if (isset($_GET['start']) && isset($_GET['end'])) {
        $startDate = $_GET['start'];
        $endDate = $_GET['end'];
        $sql .= " AND transaction_date BETWEEN ? AND ?";
        $params[] = $startDate;
        $params[] = $endDate;
    }


    $sql .= " ORDER BY transaction_date";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetchAll();
    $user_data = $result;

    $_SESSION['data_export'] = $result;
// Array untuk nama kategori
$categories = [
    1 => "Deposito", 2 => "Gaji", 3 => "Hibah", 4 => "Investasi", 5 => "Pengembalian Dana",
    6 => "Penjualan", 7 => "Penyewaan", 8 => "Tabungan", 9 => "Lainnya",
    10 => "Asuransi", 11 => "Belanja", 12 => "Elektronik", 13 => "Hiburan", 14 => "Kecantikan",
    15 => "Kesehatan", 16 => "Makanan", 17 => "Pendidikan", 18 => "Tagihan", 19 => "Transportasi", 20 => "Lainnya"
];
?>
<table class=table-cetak>
<tr>
    <th>Jenis Transaksi</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
    <th>Kategori</th>
    <th>Deskripsi</th>
</tr>


<?php
    foreach ($user_data as $transaction){
        // Menentukan gambar berdasarkan kategori
        ?>
            <tr>
            <td><?php echo (($transaction['category_id'] <= 9) ? "Pemasukan" : "Pengeluaran")  ?></td>
            <td> Rp <?php echo number_format($transaction['amount'], 2, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($transaction['transaction_date']); ?></td>
            <td> <?php echo htmlspecialchars($categories[$transaction['category_id']]); ?></td>
            <td> <?php echo htmlspecialchars($transaction['description']); ?></td>
            </tr>
    <?php };
?>
</table>