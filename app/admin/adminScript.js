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

// Script untuk menghapus pengguna
document.querySelectorAll('.delete-user-btn').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.getAttribute('data-id');
        if (confirm('Are you sure you want to delete this user?')) {
            window.location.href = `../action/delete_user_action.php?id=` + userId;
        }
    });
});

// Script untuk menambah admin
document.getElementById('add-admin-btn').addEventListener('click', function() {
    window.location.href = '../action/add_admin_action.php';
});

// Script untuk menghapus artikel
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function() {
        const articleId = this.getAttribute('data-id');
        if (confirm('Are you sure you want to delete this article?')) {
            window.location.href = '../action/delete_article_action.php?id=' + articleId;
        }
    });
});
