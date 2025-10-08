document.addEventListener('DOMContentLoaded', function () {
    const menuItems = document.querySelectorAll('aside div');
    const contentItems = document.querySelectorAll('.content');

    menuItems.forEach(item => {
        item.addEventListener('click', function () {
            // Hapus 'selected' class dari menu items
            menuItems.forEach(menu => menu.classList.remove('selected'));
            // Tambahkan 'selected' class ke menu item yang di klik
            item.classList.add('selected');

            // Hide konten selain di klik
            contentItems.forEach(content => content.classList.add('hidden'));
            document.getElementById(item.id + '-content').classList.remove('hidden');
        });
    });
});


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



function openForm() {
    var form = document.getElementById("input-form");
    form.classList.remove("hide");
    form.classList.add("show");
}

function closeForm() {
    var form = document.getElementById("input-form");
    form.classList.remove("show");
    form.classList.add("hide");
}

function confirmDelete(event) {
    if (!confirm("Apakah Anda yakin ingin menghapus transaksi ini?")) {
        event.preventDefault(); // Batalkan penghapusan jika pengguna memilih "No"
    }
}