<?php
session_start();
include '../includes/db_config.php';
include '../includes/check_login.php';

//Atur waktu sesi
if (!isset($_SESSION['mulai'])) {
    $_SESSION['mulai'] = time();
} else {
    if (time() - $_SESSION['mulai'] > 1800) { //Waktu masa berlaku sesi 30 menit
        session_unset();
        session_destroy();
        header("Location: action/logout_action.php");
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Rupiah</title>
    <link rel="stylesheet" href="main.css">
    <link rel="icon" href="../images/favicon.ico">
</head>
<script src="https://kit.fontawesome.com/75b957f7e0.js" crossorigin="anonymous"></script>
<script src="main.js"></script>
<script src="filter_handler.js"></script>
<script src="cetak_handler.js"></script>

<body>
    <aside>
        <!-- Side Menu -->
        <img id="profile-pict" src="<?php echo htmlspecialchars($profilePicture); ?>" alt="Profile Picture">
        <?php echo "<div id='profile-name'> <p>" . $username . "</p> </div>"; ?>
        <div id="dashboard" class="selected">
            <i class="fa-solid fa-chart-line"></i>
            <p>Dashboard</p>
        </div>
        <div id="input-data">
            <i class="fa-solid fa-pencil" style="color: #ffffff;"></i>
            <p>Input Data</p>
        </div>
        <div id="cetak-data">
            <i class="fa-solid fa-print" style="color: #ffffff;"></i>
            <p>Cetak Data</p>
        </div>
        <div id="settings">
            <i class="fa-solid fa-gear" style="color: #ffffff;"></i>
            <p>Settings</p>
        </div>
        <a href="action/logout_action.php">
            <i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i>
            <p>Log Out</p>
        </a>
    </aside>
    <main>
        <!-- Dashboard -->
        <div id="dashboard-content" class="content">
            <?php include 'dashboard.php'; ?>
        </div>

        <!-- Input Data -->
        <div id="input-data-content" class="content hidden">
            <div class="header-box">
                <?php include 'header-input.php' ?>
            </div>

            <!-- Display Transactions -->
            <div class="transactions">
                <?php include 'transactions.php'; ?>
            </div>

            <!-- Input Transactions -->
            <div class="form-popup" id="input-form">
                <?php include 'input-transaction.php'; ?>
            </div>
        </div>

        <!-- Cetak Ringkasan-->
        <div id="cetak-data-content" class="content hidden">
            <div class="cetak-content">
                <div class="cetak-menu">
                    <h1>Pilih Tanggal</h1>
                    <label for="tanggal-awal">Tanggal Awal:</label>
                    <input type="date" name="tanggal-awal" id="tanggal-awal">

                    <label for="tanggal-akhir">Tanggal Akhir:</label>
                    <input type="date" name="tanggal-akhir" id="tanggal-akhir">

                    <button id="cetak-proses" value="proses">Proses</button>
                    <a href="export-xls.php"><button id="export-xls" value="export">Export</button></a>
                </div>
                <div class="data-table">
                    <?php include 'cetak-data-table.php'; ?>
                </div>
            </div>

        </div>
        </div>

        <!-- Settings -->
        <div id="settings-content" class="content hidden">
            <h3>Foto Profil</h3>
            <form action="upload_profile_picture.php" method="post" enctype="multipart/form-data">
                <label for="profile_picture">Upload Profile Picture:</label>
                <input type="file" name="profile_picture" id="profile_picture" accept="image/*" required>
                <input type="submit" name="submit" value="Upload">
            </form>
            <form action="delete_profile_picture.php" method="post">
                <label for="delete-profile-pict">Hapus Foto Profil: </label>
                <input type="submit" name="delete" id="delete-profile-pict" value="Delete Profile Picture">
            </form>
        </div>
    </main>
</body>

</html>