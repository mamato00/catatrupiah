<?php
    session_start();
    include '../../includes/db_config.php';
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        // Ensure user_id is set in the session
        if (!isset($_SESSION['user_id'])) {
            echo "<script>alert('User not logged in');
            window.location = ../../login/login.php</script>";
        }

        $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
        if ($stmt->execute([$_GET['id']])) {
            $data = $stmt->fetch();
        } else {
            echo "<script>alert('Something went wrong'); window.location = 'main.php';</script>";
        }

    
        // Retrieve form data
        $kategori = $data['category_id'];
        $nilai = $data['amount'];
        $tanggal = $data['transaction_date'];
        $deskripsi = $data['description'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Rupiah</title>
    <link rel="stylesheet" href="../main.css">
    <style>
        body {
            background-color: #006769;
        }
    </style>
</head>
<body>
    <form action="edit_action.php?id=<?php echo $_GET['id'] ?>" class="form-container" method="post">
        <h2>Edit Transaksi</h2>
        <p><b>Kategori Transaksi</b></p>
        <div class="radio-box">
            <input type="radio" id="pemasukan" value="Pemasukan" name="kategori" <?php if($kategori <= 9) echo 'checked'; ?>>
            <label for="pemasukan" name="kategori">Pemasukan</label>
            <input type="radio" id="pengeluaran" value="Pengeluaran" name="kategori" required <?php if($kategori > 9) echo 'checked'; ?>>
            <label for="pengeluaran" name="kategori">Pengeluaran</label>
        </div>

        <select class="kategori" id="kategori-pemasukan" name="kategori-pemasukan">
            <option value="1" <?php if($kategori == 1) echo 'selected'; ?>>Deposito</option>
            <option value="2" <?php if($kategori == 2) echo 'selected'; ?>>Gaji</option>
            <option value="3" <?php if($kategori == 3) echo 'selected'; ?>>Hibah</option>
            <option value="4" <?php if($kategori == 4) echo 'selected'; ?>>Investasi</option>
            <option value="5" <?php if($kategori == 5) echo 'selected'; ?>>Pengembalian Dana</option>
            <option value="6" <?php if($kategori == 6) echo 'selected'; ?>>Penjualan</option>
            <option value="7" <?php if($kategori == 7) echo 'selected'; ?>>Penyewaan</option>
            <option value="8" <?php if($kategori == 8) echo 'selected'; ?>>Tabungan</option>
            <option value="9" <?php if($kategori == 9) echo 'selected'; ?>>Lainnya</option>
        </select>

        <select class="kategori hidden" id="kategori-pengeluaran" name="kategori-pengeluaran">
            <option value="10" <?php if($kategori == 10) echo 'selected'; ?>>Asuransi</option>
            <option value="11" <?php if($kategori == 11) echo 'selected'; ?>>Belanja</option>
            <option value="12" <?php if($kategori == 12) echo 'selected'; ?>>Elektronik</option>
            <option value="13" <?php if($kategori == 13) echo 'selected'; ?>>Hiburan</option>
            <option value="14" <?php if($kategori == 14) echo 'selected'; ?>>Kecantikan</option>
            <option value="15" <?php if($kategori == 15) echo 'selected'; ?>>Kesehatan</option>
            <option value="16" <?php if($kategori == 16) echo 'selected'; ?>>Makanan</option>
            <option value="17" <?php if($kategori == 17) echo 'selected'; ?>>Pendidikan</option>
            <option value="18" <?php if($kategori == 18) echo 'selected'; ?>>Tagihan</option>
            <option value="19" <?php if($kategori == 19) echo 'selected'; ?>>Transportasi</option>
            <option value="20" <?php if($kategori == 20) echo 'selected'; ?>>Lainnya</option>
        </select>

        <label for="nilai">Nilai</label>
        <input type="number" name="nilai" id="nilai" required value="<?php echo $nilai ?>">

        <label for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" value="<?php echo $tanggal ?>" required>

        <label for="deskripsi">Deskripsi</label>
        <input type="text" name="deskripsi" id="deskripsi" value="<?php echo $deskripsi ?>">

        <button type="submit" class="btn">Edit</button>
        <button type="button" class="btn cancel" onclick="cancel()">Batal</button>
    </form>
</div>
</body>
<script>
    function cancel() {
        window.location = "../main.php";
    }

    document.addEventListener('DOMContentLoaded', function () {
    const pemasukanRadio = document.getElementById('pemasukan');
    const pengeluaranRadio = document.getElementById('pengeluaran');
    const kategoriPemasukan = document.getElementById('kategori-pemasukan');
    const kategoriPengeluaran = document.getElementById('kategori-pengeluaran');

    function toggleCategorySelect() {
        if (pemasukanRadio.checked) {
            kategoriPemasukan.classList.remove('hidden');
            kategoriPengeluaran.classList.add('hidden');
        } else if (pengeluaranRadio.checked) {
            kategoriPemasukan.classList.add('hidden');
            kategoriPengeluaran.classList.remove('hidden');
        }
    }

    pemasukanRadio.addEventListener('change', toggleCategorySelect);
    pengeluaranRadio.addEventListener('change', toggleCategorySelect);

    // Initial call to set the correct state on page load
    toggleCategorySelect();
});
</script>
</html>
