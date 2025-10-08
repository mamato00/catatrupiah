<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Rupiah</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,400;0,600;1,200;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="icon" href="images/favicon.ico">
</head>

<body>
    <header>
        <a href="index.php"><img src="images/LogoTeksPutih.png" class="logo"></a>
        <img src="images/menu.png" alt="Menu" id="menu-icon">
        <nav>
            <ul id="nav-links">
                <li><a href="#">Home</a></li>
                <li><a href="#about-section">About</a></li>
                <li><a href="#features-section">Feature</a></li>
                <li><a href="#contact-section">Contact</a></li>
                <li><a href="login/login.php" class="login-button">Sign in</a></li>
            </ul>
        </nav>
        <div class="hero">
            <h1>Catat <span class="hero-text">Rupiah</span></h1>
            <h2>"Mencatat Keuangan, Meraih Kesuksesan Finansial"</h2>
            <h3 class><a href="login/login.php">Get Started</a></h3>
        </div>
    </header>
    <div class="sidebar-menu">
        <a onclick="closeMenu()"><button>X</button></a>
        <ul id="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#about-section">About</a></li>
            <li><a href="#features-section">Feature</a></li>
            <li><a href="#contact-section">Contact</a></li>
        </ul>
    </div>

    <!-- Articles Section -->
    <section id="articles-section" class="section-3">
        <div class="articles-container">
            <button class="prev-btn" onclick="slide(-1)">&#10094;</button>
            <div class="articles-wrapper">
                <?php
                include 'includes/db_config.php';

                // Fetch articles from the database
                try {
                    $query = "SELECT * FROM articles";
                    $stmt = $pdo->query($query);
                    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($articles) > 0) {
                        foreach ($articles as $article) {
                            echo "<a href='article_viewer.php?id=". $article['id'] ."'><div class='article-card'>";
                            echo "<img src='" . htmlspecialchars($article['photo']) . "' alt='Article Photo' width=200px>";
                            echo "<h2>" . htmlspecialchars($article['title']) . "</h2></a>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p>No articles found</p>";
                    }
                } catch (PDOException $e) {
                    echo "<p>Error: " . $e->getMessage() . "</p>";
                }
                ?>
            </div>
            <button class="next-btn" onclick="slide(1)">&#10095;</button>
        </div>
    </section>

    <section id="about-section" class="section-1">
        <h1>Catat <span class="hero-text">Uang</span> Anda!</h1>
        <img src="images/images1.jpg" id="sec1img">
        <p>Selamat datang di CatatRupiah – Solusi Keuangan Pribadi Anda!
        Apakah Anda pernah merasa kesulitan mengelola keuangan pribadi Anda? Atau mungkin bingung dengan aliran pemasukan dan pengeluaran setiap bulannya? CatatRupiah hadir untuk memberikan kemudahan dalam mengelola keuangan Anda dengan fitur-fitur canggih yang kami tawarkan. Dengan desain yang intuitif dan mudah digunakan, kami memastikan Anda dapat memantau dan mengontrol keuangan dengan lebih baik.</p>
    </section>

    <section id="features-section" class="section-2">
        <h1>Fitur - Fitur</h1>
        <div class="fitur-fitur">
            <div class="fitur-container">
                <img src="images/f1.png">
                <h2>Dashboard Bulanan</h2>
                <p>Pantau kondisi keuangan Anda setiap bulan dengan tampilan yang jelas dan ringkas. Dashboard kami memberikan gambaran lengkap tentang pemasukan, pengeluaran, dan saldo akhir Anda. Semua informasi penting dapat diakses dalam satu tempat, membuat manajemen keuangan menjadi lebih mudah.</p>
            </div>
            <div class="fitur-container">
                <img src="images/f2.png">
                <h2>Analisis Grafik</h2>
                <p>Visualisasikan data keuangan Anda dengan grafik yang informatif dan menarik. Fitur ini membantu Anda memahami tren pengeluaran dan pemasukan, sehingga Anda dapat membuat keputusan keuangan yang lebih cerdas. Identifikasi pola pengeluaran yang tidak perlu dan optimalkan anggaran Anda dengan mudah.</p>
            </div>
            <div class="fitur-container">
                <img src="images/f3a.png">
                <h2>Cetak Data</h2>
                <p>Perlukan laporan keuangan untuk analisis lebih lanjut atau presentasi? Dengan CatatRupiah, Anda dapat mencetak semua catatan transaksi dengan mudah. Fitur ini memastikan Anda memiliki dokumentasi lengkap dari seluruh aktivitas keuangan Anda yang bisa diakses kapan saja.</p>
            </div>
        </div>
    </section>
    <footer id="contact-section">
        <div class="footer-left">
            <h1>Catat <span class="hero-text">Uang</span>mu <br> Sekarang Juga!</h1>
            <address><img src="images/mail.png"><a href="mailto:222212610@stis.ac.id">222212610@stis.ac.id</a></address>
            <p>Illustration and icon by : www.freepik.com</p>
        </div>
        <div class="footer-right">
            <div class="logo-container">
                <a href="#"><img src="images/fb.png"></a>
                <a href="#"><img src="images/ig.png"></a>
                <a href="#"><img src="images/wa.png"></a>
            </div>
            <p>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Persyaratan & Ketentuan</a>
            </p>
        </div>
    </footer>

    <script>
        const menuIcon = document.getElementById("menu-icon");
        let menuDisp = document.querySelector(".sidebar-menu");

        menuIcon.addEventListener("click", function() {
            menuDisp.style.transform = "translateX(0)";
        });

        function closeMenu() {
            menuDisp.style.transform = "translateX(100%)";
        }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });

                if (menuDisp.style.transform === "translateX(0)") {
                    closeMenu();
                }
            });
        });

    // Sliding functionality
    let currentIndex = 0;
    const articlesWrapper = document.querySelector('.articles-wrapper');
    const articles = document.querySelectorAll('.article-card');

    function slide(direction) {
        const totalArticles = articles.length;
        currentIndex = (currentIndex + direction + totalArticles) % totalArticles;
        const offset = -currentIndex * 25;
        articlesWrapper.style.transform = `translateX(${offset}%)`;
    }
    </script>
</body>
</html>
