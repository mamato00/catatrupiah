<?php
if (!isset($_SESSION['mulai'])) {
    session_start();
    $_SESSION['mulai'] = time();
}
include '../includes/db_config.php';

$user_id = $_SESSION['user_id'];
$params = [$user_id];

// Initialize the SQL query with the base part
$sql = "SELECT * FROM transactions WHERE user_id = ?";

// Append conditions based on the query parameters
if (isset($_GET['pemasukan']) && $_GET['pemasukan'] == '0') {
    $sql .= " AND category_id > 9";
}

if (isset($_GET['pengeluaran']) && $_GET['pengeluaran'] == '0') {
    $sql .= " AND category_id <= 9";
}

if (isset($_GET['category']) && $_GET['category'] != 'none') {
    $filterBy = $_GET['category'];
    if ($filterBy == 20) {
        $sql .= " AND (category_id = ? OR category_id = 9)";
    } else {
        $sql .= " AND category_id = ?";
    }

    array_push($params, $filterBy);
}

if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
    $search = '%' . $_GET['keyword'] . '%';
    $sql .= " AND (description LIKE ? OR amount LIKE ? OR transaction_date LIKE ?)";
    array_push($params, $search);
    array_push($params, $search);
    array_push($params, $search);
}

if (isset($_GET['orderby'])) {
    $orderBy = $_GET['orderby'];
    if ($orderBy == "dates") {
        $sql .= " ORDER BY transaction_date";
    } elseif ($orderBy == "amount") {
        $sql .= " ORDER BY amount";
    }
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$result = $stmt->fetchAll();
$user_data = $result;

// Array untuk nama kategori
$categories = [
    1 => "Deposito", 2 => "Gaji", 3 => "Hibah", 4 => "Investasi", 5 => "Pengembalian Dana",
    6 => "Penjualan", 7 => "Penyewaan", 8 => "Tabungan", 9 => "Lainnya",
    10 => "Asuransi", 11 => "Belanja", 12 => "Elektronik", 13 => "Hiburan", 14 => "Kecantikan",
    15 => "Kesehatan", 16 => "Makanan", 17 => "Pendidikan", 18 => "Tagihan", 19 => "Transportasi", 20 => "Lainnya"
];

foreach ($user_data as $transaction) {
    // Menentukan gambar berdasarkan kategori
    $img_src = ($transaction['category_id'] <= 9) ? "../images/pemasukan.png" : "../images/pengeluaran.png"; 
    ?>
    <div class="transaction-card">
        <img src="<?php echo htmlspecialchars($img_src); ?>" alt="Category Image" class="category-image">
        <p id="amount"> Rp <?php echo number_format($transaction['amount'], 2, ',', '.'); ?></p>
        <p id="date"><?php echo htmlspecialchars($transaction['transaction_date']); ?></p>
        <p id='kat'> <?php echo htmlspecialchars($categories[$transaction['category_id']]); ?></p>
        <p id='desc'> <?php echo htmlspecialchars($transaction['description']); ?></p>
        <a href='action/edit_form.php?id=<?php echo htmlspecialchars($transaction['id']); ?>'>
            <img class="transaction-tools edit" src="../images/edit.png" alt="Edit">
        </a>
        <a href='action/delete_action.php?id=<?php echo htmlspecialchars($transaction['id']); ?>' onclick="confirmDelete(event)">
            <img class="transaction-tools delete" src="../images/delete.png" alt="Delete">
        </a>
    </div>
<?php } ?>
