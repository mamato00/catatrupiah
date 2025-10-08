<div id="add-input-box" onclick="openForm()"><i class="fa-solid fa-plus" style="color: #ffffff;"></i> <p>Tambah Data</p></div>
<div id="filter-box">
    <i class="fa-solid fa-magnifying-glass" style="color: #ffffff;"> <input type="text" name="search-box" id="search-box"></i>
    <i class="fa-solid fa-arrow-down-short-wide" style="color: #ffffff;"> 
    <select id="sort-type">
        <option selected>None</option>
        <option name="dates" value="dates">Tanggal</option>
        <option name="amount" value="amount">Amount</option>
    </select>
    </i>
    <i class="fa-solid fa-filter" style="color: #ffffff;">
    <select id="filter-type">
        <option selected value="none">None</option>
        <optgroup label="Pemasukan">
            <option name="deposito" value="1">Deposito</option>
            <option name="gaji" value="2">Gaji</option>
            <option name="hibah" value="3">Hibah</option>
            <option name="investasi" value="4">Investasi</option>
            <option name="refund" value="5">Pengembalian Dana</option>
            <option name="penjualan" value="6">Penjualan</option>
            <option name="penyewaan" value="7">Penyewaan</option>
            <option name="tabungan" value="8">Tabungan</option>
        </optgroup>
        <optgroup label="Pengeluaran">
            <option name="asuransi" value="10">Asuransi</option>
            <option name="belanja" value="11">Belanja</option>
            <option name="elektronik" value="12">Elektronik</option>
            <option name="hiburan" value="13">Hiburan</option>
            <option name="kecantikan" value="14">Kecantikan</option>
            <option name="kesehatan" value="15">Kesehatan</option>
            <option name="makanan" value="16">Makanan</option>
            <option name="pendidikan" value="17">Pendidikan</option>
            <option name="tagihan" value="18">Tagihan</option>
            <option name="transportasi" value="19">Transportasi</option>
        </optgroup>
        <option name="lainnya" value="20">Lainnya</option>
    </select>
    </i>
    <div>
        <input type="checkbox" name="filter-pemasukan" id="filter-pemasukan" checked value="1"></input>
        <label for="filter-pemasukan">Pemasukan</label>
    </div>

    <div>
        <input type="checkbox" name="filter-pengeluaran" id="filter-pengeluaran" checked value="1"></input> 
        <label for="filter-pengeluaran">Pengeluaran</label>
    </div>
</div>