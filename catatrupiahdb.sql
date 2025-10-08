-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2024 at 04:48 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `catatrupiahdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `author` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `content`, `author`, `photo`, `created_at`) VALUES
(4, 'Pentingnya Mencatat Keuangan Pribadi', ' <h2>Mengapa Mencatat Keuangan Itu Penting?</h2>\r\n        <p>Mencatat keuangan pribadi adalah langkah krusial untuk menjaga kestabilan finansial dan mencapai tujuan keuangan jangka panjang. Tanpa pencatatan yang baik, kita bisa kehilangan kendali atas pengeluaran, terjebak dalam utang, dan kesulitan mencapai target finansial seperti membeli rumah atau pensiun dini.</p>\r\n        \r\n        <h2>Manfaat Mencatat Keuangan:</h2>\r\n        <p><strong>Mengontrol Pengeluaran:</strong> Dengan mencatat setiap pengeluaran, kita dapat mengetahui ke mana uang kita pergi dan mengidentifikasi kebiasaan buruk yang mungkin perlu diubah.</p>\r\n        <p><strong>Membantu Perencanaan Anggaran:</strong> Catatan keuangan yang rapi memudahkan kita dalam menyusun anggaran bulanan yang realistis dan sesuai dengan pendapatan.</p>\r\n        <p><strong>Mengidentifikasi Pengeluaran Tidak Perlu:</strong> Pencatatan yang teliti membantu kita menemukan pengeluaran yang tidak perlu atau bisa dikurangi.</p>\r\n        <p><strong>Meningkatkan Tabungan:</strong> Dengan memahami pola pengeluaran, kita bisa menyisihkan lebih banyak uang untuk ditabung atau diinvestasikan.</p>\r\n        <p><strong>Persiapan Darurat:</strong> Catatan keuangan yang baik memungkinkan kita mempersiapkan dana darurat yang cukup untuk menghadapi situasi tak terduga.</p>\r\n        \r\n        <h2>Cara Memulai Mencatat Keuangan:</h2>\r\n        <p><strong>Gunakan Aplikasi Keuangan:</strong> Ada banyak aplikasi yang dirancang untuk memudahkan pencatatan keuangan, seperti CatatRupiah yang sudah dilengkapi fitur visualisasi grafik.</p>\r\n        <p><strong>Buat Buku Catatan Keuangan:</strong> Metode manual dengan buku catatan atau spreadsheet juga efektif, terutama jika Anda lebih suka cara tradisional.</p>\r\n        <p><strong>Lakukan Secara Rutin:</strong> Pastikan untuk mencatat pengeluaran setiap hari atau setiap minggu untuk menjaga akurasi dan ketertiban catatan.</p>\r\n    ', 'admin', 'uploads/articles/close-up-person-writing-buy-house-spiral-notepad-with-keys-calculator-house-model.jpg', '2024-06-11 10:47:22'),
(5, 'Tren dan Informasi Keuangan Terbaru', '<h2>Tren Keuangan Terbaru di Tahun 2024</h2>\r\n        <p>Setiap tahun, dunia keuangan selalu menghadirkan tren baru yang mempengaruhi cara kita mengelola uang. Berikut adalah beberapa tren keuangan yang sedang naik daun pada tahun 2024:</p>\r\n        \r\n        <p><strong>Digital Banking dan Fintech:</strong> Semakin banyak orang yang beralih ke bank digital dan layanan fintech untuk kemudahan, biaya rendah, dan fitur inovatif seperti analitik keuangan dan manajemen anggaran otomatis.</p>\r\n        <p><strong>Cryptocurrency dan DeFi:</strong> Mata uang digital seperti Bitcoin dan Ethereum tetap populer, dan semakin banyak layanan keuangan terdesentralisasi (DeFi) yang menawarkan investasi tanpa perantara tradisional.</p>\r\n        <p><strong>Green Finance:</strong> Investasi berkelanjutan dan ramah lingkungan menjadi fokus, dengan banyak investor mencari cara untuk menanamkan modal mereka dalam proyek yang mendukung kelestarian lingkungan.</p>\r\n        <p><strong>Financial Inclusion:</strong> Upaya untuk meningkatkan inklusi keuangan terus berlanjut, dengan banyak inisiatif yang bertujuan untuk menyediakan layanan keuangan bagi yang tidak memiliki akses sebelumnya, terutama di negara berkembang.</p>\r\n        <p><strong>AI dalam Keuangan:</strong> Kecerdasan buatan digunakan untuk meningkatkan layanan pelanggan, memberikan rekomendasi investasi, dan mendeteksi penipuan dengan lebih efektif.</p>\r\n<p>sumber ilustrasi: freepik.com</p>', 'admin', 'uploads/articles/man-looking-stock-market-news-computer (1).jpg', '2024-06-11 12:31:32'),
(6, 'Tips Mengelola Keuangan Pribadi', '<h2>Tips Efektif Mengelola Keuangan Pribadi</h2>\r\n        <p>Mengelola keuangan pribadi adalah keterampilan penting yang dapat membantu kita mencapai stabilitas dan kesejahteraan finansial. Berikut adalah beberapa tips untuk mengelola keuangan pribadi dengan efektif:</p>\r\n        \r\n        <p><strong>Buat Anggaran:</strong> Susun anggaran bulanan yang mencakup semua sumber pendapatan dan pengeluaran. Pastikan untuk mengalokasikan sebagian pendapatan untuk tabungan dan investasi.</p>\r\n        <p><strong>Prioritaskan Hutang:</strong> Bayar hutang dengan bunga tinggi terlebih dahulu untuk mengurangi beban finansial. Pertimbangkan untuk melakukan konsolidasi hutang jika memungkinkan.</p>\r\n        <p><strong>Simpan Dana Darurat:</strong> Usahakan untuk memiliki dana darurat yang setara dengan 3-6 bulan pengeluaran untuk mengantisipasi situasi tak terduga.</p>\r\n        <p><strong>Investasi Secara Teratur:</strong> Mulailah berinvestasi sedini mungkin dan lakukan secara konsisten. Diversifikasi investasi Anda untuk mengurangi risiko.</p>\r\n        <p><strong>Hindari Pengeluaran Impulsif:</strong> Selalu pikirkan dua kali sebelum melakukan pembelian besar. Tanyakan pada diri sendiri apakah barang tersebut benar-benar dibutuhkan.</p>\r\n        <p><strong>Evaluasi Keuangan Secara Berkala:</strong> Tinjau keuangan Anda secara rutin, minimal setiap bulan, untuk memastikan bahwa Anda tetap pada jalur yang benar dalam mencapai tujuan keuangan.</p>', 'admin', 'uploads/articles/stock-market-exchange-economics-investment-graph (1).jpg', '2024-06-11 12:33:10'),
(7, 'Menghadapi Krisis Keuangan dengan Bijak', '<h2>Strategi Menghadapi Krisis Keuangan</h2>\r\n        <p>Krisis keuangan bisa datang kapan saja, baik dalam bentuk kehilangan pekerjaan, situasi darurat medis, atau bahkan resesi ekonomi. Berikut beberapa strategi yang bisa membantu Anda bertahan dan pulih dari krisis keuangan:</p>\r\n        \r\n        <p><strong>Evaluasi Anggaran:</strong> Segera tinjau dan sesuaikan anggaran Anda untuk memotong pengeluaran yang tidak penting dan mengalokasikan lebih banyak untuk kebutuhan pokok.</p>\r\n        <p><strong>Manfaatkan Bantuan Pemerintah:</strong> Cari tahu dan manfaatkan program bantuan pemerintah atau lembaga lainnya yang mungkin tersedia untuk membantu meringankan beban finansial Anda.</p>\r\n        <p><strong>Negosiasikan Utang:</strong> Jika memiliki hutang, coba negosiasikan dengan kreditur untuk penangguhan pembayaran atau pengurangan bunga.</p>\r\n        <p><strong>Cari Sumber Pendapatan Tambahan:</strong> Pertimbangkan pekerjaan paruh waktu atau usaha sampingan untuk menambah pemasukan.</p>\r\n        <p><strong>Prioritaskan Kesehatan Mental dan Fisik:</strong> Krisis keuangan bisa sangat menekan, jadi penting untuk menjaga kesehatan mental dan fisik agar tetap bisa mengambil keputusan yang baik.</p>\r\n        <p><strong>Belajar dari Krisis:</strong> Setelah krisis berlalu, evaluasi kembali situasi keuangan Anda dan buat rencana untuk meningkatkan ketahanan finansial di masa depan, seperti meningkatkan tabungan darurat atau mencari asuransi yang lebih baik.</p>\r\n    </article>', 'admin', 'uploads/articles/jar-coins-economy-crisis-concept.jpg', '2024-06-11 12:35:01');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_date` date NOT NULL,
  `category_id` int(11) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `amount`, `transaction_date`, `category_id`, `description`) VALUES
(39, 4, 250000.00, '2024-06-18', 2, 'tessssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss'),
(50, 4, 25000.00, '2024-06-18', 2, 'tess2'),
(59, 4, 123321.00, '2024-06-26', 18, ''),
(62, 4, 663467.00, '2024-06-15', 4, ''),
(66, 8, 2000000.00, '2024-05-07', 2, 'Gajian cuy'),
(67, 8, 250000.00, '2024-05-02', 16, 'Bayar Makan Bulanan'),
(68, 8, 100000.00, '2024-05-03', 12, 'Listrik'),
(69, 8, 150000.00, '2024-05-04', 7, 'Uang sewa motor'),
(70, 8, 2500000.00, '2024-05-01', 2, ''),
(74, 4, 250000.00, '2024-06-26', 4, 'inves'),
(75, 4, 150000.00, '2024-06-27', 13, 'have fun'),
(78, 4, 4336345.00, '2024-06-26', 9, ''),
(79, 4, 500000.00, '2024-06-26', 15, 'medical check up'),
(81, 4, 250000.99, '2024-06-27', 7, 'sewa motor'),
(82, 4, 100000.00, '2024-06-19', 16, ''),
(83, 4, 25000000.00, '2024-06-13', 2, ''),
(84, 4, 10000000.00, '2024-06-18', 13, 'foya foya'),
(85, 4, 1400000.00, '2024-06-13', 12, 'bayar listrik');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `profile_picture`) VALUES
(4, 'udin', 'udin@gmail.com', '3af4c9341e31bce1f4262a326285170d', 'user', '../uploads/profile_pictures/profile_6667a9ecb8f759.77029830.jpg'),
(8, 'user', 'user@gmail.com', 'ee11cbb19052e40b07aac0ca060c23ee', 'user', NULL),
(18, 'admin', 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3', 'admin', NULL),
(21, 'admin2', 'admin2@gmail.com', 'c84258e9c39059a89ab77d846ddab909', 'admin', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`,`username`,`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
