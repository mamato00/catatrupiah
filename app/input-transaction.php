<form action="action/input_action.php" class="form-container" method="post">
                    <h2>Input Transaksi</h2>
                    <p><b>Kategori Transaksi</b></p>
                    <div class="radio-box">
                        <input type="radio" id="pemasukan" value="Pemasukan" name="kategori">
                        <label for="pemasukan" name="kategori">Pemasukan</label>
                        <input type="radio" id="pengeluaran" value="Pengeluaran" name="kategori" required checked>
                        <label for="pengeluaran" name="kategori">Pengeluaran</label>
                    </div>

                    <select class="kategori" id="kategori-pemasukan" name="kategori-pemasukan">
                        <option value="1">Deposito</option>
                        <option value="2" selected>Gaji</option>
                        <option value="3">Hibah</option>
                        <option value="4">Investasi</option>
                        <option value="5">Pengembalian Dana</option>
                        <option value="6">Penjualan</option>
                        <option value="7">Penyewaan</option>
                        <option value="8">Tabungan</option>
                        <option value="9">Lainnya</option>
                    </select>

                    <select class="kategori hidden" id="kategori-pengeluaran" name="kategori-pengeluaran">
                        <option value="10">Asuransi</option>
                        <option value="11">Belanja</option>
                        <option value="12">Elektronik</option>
                        <option value="13">Hiburan</option>
                        <option value="14">Kecantikan</option>
                        <option value="15">Kesehatan</option>
                        <option value="16" selected>Makanan</option>
                        <option value="17">Pendidikan</option>
                        <option value="18">Tagihan</option>
                        <option value="19">Transportasi</option>
                        <option value="20">Lainnya</option>
                    </select>

                    <label for="nilai">Nilai</label>
                    <input type="number" name="nilai" id="nilai" required>

                    <label for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required>

                    <label for="deskripsi">Deskripsi</label>
                    <input type="text" name="deskripsi" id="deskripsi">

                    <button type="submit" class="btn">Tambah</button>
                    <button type="button" class="btn cancel" onclick="closeForm()">Batal</button>
                </form>
<script src="main.js"></script>