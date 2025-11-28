-- Database: `cv6`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$g.p/g/N3/g/N3/g/N3/g/N3/g/N3/g/N3/g/N3/g/N3/g/N3/g.p'); -- password: admin

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `identitas`
--

CREATE TABLE `identitas` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `deskripsi_diri` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `sosial_media` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `identitas`
--

INSERT INTO `identitas` (`id`, `nama_lengkap`, `foto`, `deskripsi_diri`, `email`, `telepon`, `alamat`, `sosial_media`) VALUES
(1, 'John Doe', 'profile.jpg', 'A passionate web developer with 5 years of experience in creating modern and responsive websites.', 'john.doe@example.com', '081234567890', 'Jakarta, Indonesia', '{"linkedin":"linkedin.com/in/johndoe","github":"github.com/johndoe"}
');

-- --------------------------------------------------------

--
-- Table structure for table `karya`
--

CREATE TABLE `karya` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `jenjang` varchar(100) NOT NULL,
  `instansi` varchar(255) NOT NULL,
  `jurusan` varchar(255) NOT NULL,
  `tahun_masuk` year(4) NOT NULL,
  `tahun_lulus` year(4) NOT NULL,
  `lokasi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `posisi` varchar(255) NOT NULL,
  `instansi` varchar(255) NOT NULL,
  `tahun` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penyelenggara` varchar(255) NOT NULL,
  `tahun` year(4) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `skill`
--

CREATE TABLE `skill` (
  `id` int(11) NOT NULL,
  `nama_skill` varchar(100) NOT NULL,
  `level` enum('basic','intermediate','advanced') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `video_background`
--

CREATE TABLE `video_background` (
  `id` int(11) NOT NULL,
  `video_type` enum('local','youtube') NOT NULL,
  `video_path` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

ALTER TABLE `admin` ADD PRIMARY KEY (`id`);
ALTER TABLE `artikel` ADD PRIMARY KEY (`id`);
ALTER TABLE `identitas` ADD PRIMARY KEY (`id`);
ALTER TABLE `karya` ADD PRIMARY KEY (`id`);
ALTER TABLE `pendidikan` ADD PRIMARY KEY (`id`);
ALTER TABLE `pengalaman` ADD PRIMARY KEY (`id`);
ALTER TABLE `prestasi` ADD PRIMARY KEY (`id`);
ALTER TABLE `skill` ADD PRIMARY KEY (`id`);
ALTER TABLE `video_background` ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `admin` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `artikel` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `identitas` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `karya` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `pendidikan` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `pengalaman` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `prestasi` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `skill` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `video_background` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
