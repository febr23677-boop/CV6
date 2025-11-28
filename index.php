<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<?php 
    include 'config.php';
    $sql_video = "SELECT * FROM video_background WHERE is_active = 1 LIMIT 1";
    $result_video = $conn->query($sql_video);
    $video = $result_video->fetch_assoc();
?>
<body class="dark-mode<?php if ($video && $video['is_active']) { echo ' video-active'; } ?>">

    <div id="tsparticles"></div>

    <div class="theme-switcher" onclick="toggleTheme()">🌙</div>

    <!-- Hero Section -->
    <?php
    $sql_identitas = "SELECT * FROM identitas LIMIT 1";
    $result_identitas = $conn->query($sql_identitas);
    $identitas = $result_identitas->fetch_assoc();
    ?>
    <header class="hero-section">
        <?php
        if ($video && $video['is_active']) {
            if ($video['video_type'] == 'local') {
                echo '<video autoplay muted loop id="bg-video">';
                echo '<source src="uploads/' . htmlspecialchars($video['video_path']) . '" type="video/mp4">';
                echo 'Your browser does not support HTML5 video.';
                echo '</video>';
            } elseif ($video['video_type'] == 'youtube') {
                $youtube_url = $video['video_path'];
                $video_id = '';
                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $youtube_url, $match)) {
                    $video_id = $match[1];
                }
                if ($video_id) {
                    $embed_url = 'https://www.youtube.com/embed/' . $video_id . '?autoplay=1&mute=1&loop=1&playlist=' . $video_id . '&controls=0&showinfo=0&autohide=1';
                    echo '<div id="bg-video" class="youtube-background">';
                    echo '<iframe src="' . $embed_url . '" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
                    echo '</div>';
                }
            }
        }
        ?>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <?php if ($identitas): ?>
                <img src="uploads/<?php echo htmlspecialchars($identitas['foto']); ?>" alt="Foto Profil">
                <h1><?php echo htmlspecialchars($identitas['nama_lengkap']); ?></h1>
                <p><?php echo htmlspecialchars($identitas['deskripsi_diri']); ?></p>
                <div class="social-links">
                    <?php 
                    $sosmed = json_decode($identitas['sosial_media'], true);
                    if (is_array($sosmed)) {
                        foreach ($sosmed as $key => $value) {
                            echo '<a href="' . htmlspecialchars($value) . '" target="_blank" title="' . ucfirst($key) . '">' . ucfirst($key) . '</a>';
                        }
                    }
                    ?>
                </div>
            <?php else: ?>
                <h1>Nama Anda</h1>
                <p>Deskripsi diri Anda.</p>
            <?php endif; ?>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="#identitas">Kontak</a></li>
            <li><a href="#pendidikan">Pendidikan</a></li>
            <li><a href="#pengalaman">Pengalaman</a></li>
            <li><a href="#karya">Karya</a></li>
            <li><a href="#skill">Skill</a></li>
            <li><a href="#prestasi">Prestasi</a></li>
            <li><a href="#artikel">Artikel</a></li>
        </ul>
    </nav>

    <div class="container">
        <section id="identitas" class="section" data-aos="fade-up">
            <h2>Kontak</h2>
            <?php if ($identitas): ?>
            <div class="contact-info">
                <p><strong>Email:</strong> <?php echo htmlspecialchars($identitas['email']); ?></p>
                <p><strong>Telepon:</strong> <?php echo htmlspecialchars($identitas['telepon']); ?></p>
                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($identitas['alamat']); ?></p>
            </div>
            <?php endif; ?>
        </section>

        <section id="pendidikan" class="section" data-aos="fade-up">
            <h2>Pendidikan</h2>
            <div class="grid-layout">
            <?php
                $sql_pendidikan = "SELECT * FROM pendidikan ORDER BY tahun_lulus DESC";
                $result_pendidikan = $conn->query($sql_pendidikan);
                if ($result_pendidikan->num_rows > 0) {
                    while($row = $result_pendidikan->fetch_assoc()) {
                        echo '<a href="pendidikan.php?id=' . $row['id'] . '" class="grid-item-link" data-aos="fade-up">';
                        echo '<div class="grid-item">';
                        echo '<div class="grid-item-content">';
                        echo '<h3>' . htmlspecialchars($row["instansi"]) . '</h3>';
                        echo '<p>' . htmlspecialchars($row["jenjang"]) . ' - ' . htmlspecialchars($row["jurusan"]) . '</p>';
                        echo '<p>' . htmlspecialchars($row["tahun_masuk"]) . ' - ' . htmlspecialchars($row["tahun_lulus"]) . '</p>';
                        echo '</div>';
                        echo '</div>';
                        echo '</a>';
                    }
                } else {
                    echo "<p>Belum ada data pendidikan untuk ditampilkan.</p>";
                }
            ?>
            </div>
        </section>

        <section id="pengalaman" class="section" data-aos="fade-up">
            <h2>Pengalaman</h2>
            <div class="grid-layout">
            <?php
                $sql_pengalaman = "SELECT * FROM pengalaman ORDER BY id DESC";
                $result_pengalaman = $conn->query($sql_pengalaman);
                if ($result_pengalaman->num_rows > 0) {
                    while($row = $result_pengalaman->fetch_assoc()) {
                        echo '<a href="pengalaman.php?id=' . $row['id'] . '" class="grid-item-link" data-aos="fade-up">';
                        echo '<div class="grid-item">';
                        echo '<div class="grid-item-content">';
                        echo '<h3>' . htmlspecialchars($row["posisi"]) . '</h3>';
                        echo '<p><strong>' . htmlspecialchars($row["instansi"]) . '</strong></p>';
                        echo '<p>' . htmlspecialchars($row["tahun"]) . '</p>';
                        echo '<p>' . substr(strip_tags($row["deskripsi"]), 0, 100) . '... <em>(klik untuk detail)</em></p>';
                        echo '</div>';
                        echo '</div>';
                        echo '</a>';
                    }
                } else {
                    echo "<p>Belum ada data pengalaman untuk ditampilkan.</p>";
                }
            ?>
            </div>
        </section>

        <section id="karya" class="section" data-aos="fade-up">
            <h2>Karya</h2>
            <div class="grid-layout">
            <?php
                $sql_karya = "SELECT * FROM karya ORDER BY tanggal DESC";
                $result_karya = $conn->query($sql_karya);
                if ($result_karya->num_rows > 0) {
                    while($row = $result_karya->fetch_assoc()) {
                        echo '<a href="karya.php?id=' . $row['id'] . '" class="grid-item-link" data-aos="fade-up">';
                        echo '<div class="grid-item">';
                        echo '<img src="uploads/' . htmlspecialchars($row["gambar"]) . '" alt="' . htmlspecialchars($row["judul"]) . '">';
                        echo '<div class="grid-item-content">';
                        echo '<h3>' . htmlspecialchars($row["judul"]) . '</h3>';
                        echo '<p>' . substr(strip_tags($row["deskripsi"]), 0, 100) . '... <em>(klik untuk detail)</em></p>';
                        echo '</div>';
                        echo '</div>';
                        echo '</a>';
                    }
                } else {
                    echo "<p>Belum ada data karya untuk ditampilkan.</p>";
                }
            ?>
            </div>
        </section>

        <section id="skill" class="section" data-aos="fade-up">
            <h2>Skill</h2>
            <div class="grid-layout">
            <?php
                $sql_skill = "SELECT * FROM skill ORDER BY nama_skill ASC";
                $result_skill = $conn->query($sql_skill);
                if ($result_skill->num_rows > 0) {
                    while($row = $result_skill->fetch_assoc()) {
                        echo '<div class="grid-item" data-aos="fade-up">';
                        echo '<div class="grid-item-content">';
                        echo '<h3>' . htmlspecialchars($row["nama_skill"]) . '</h3>';
                        echo '<p>Level: ' . htmlspecialchars($row["level"]) . '</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>Belum ada data skill untuk ditampilkan.</p>";
                }
            ?>
            </div>
        </section>

        <section id="prestasi" class="section" data-aos="fade-up">
            <h2>Prestasi</h2>
            <div class="grid-layout">
            <?php
                $sql_prestasi = "SELECT * FROM prestasi ORDER BY tahun DESC";
                $result_prestasi = $conn->query($sql_prestasi);
                if ($result_prestasi->num_rows > 0) {
                    while($row = $result_prestasi->fetch_assoc()) {
                        echo '<div class="grid-item" data-aos="fade-up">';
                        echo '<div class="grid-item-content">';
                        echo '<h3>' . htmlspecialchars($row["judul"]) . '</h3>';
                        echo '<p><em>' . htmlspecialchars($row["penyelenggara"]) . ' - ' . htmlspecialchars($row["tahun"]) . '</em></p>';
                        echo '<p>' . nl2br(htmlspecialchars($row["deskripsi"])) . '</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>Belum ada data prestasi untuk ditampilkan.</p>";
                }
            ?>
            </div>
        </section>

        <section id="artikel" class="section" data-aos="fade-up">
            <h2>Artikel</h2>
            <div class="grid-layout">
            <?php
                $sql_artikel = "SELECT * FROM artikel ORDER BY tanggal DESC";
                $result_artikel = $conn->query($sql_artikel);
                if ($result_artikel->num_rows > 0) {
                    while($row = $result_artikel->fetch_assoc()) {
                        echo '<a href="artikel.php?id=' . $row['id'] . '" class="grid-item-link" data-aos="fade-up">';
                        echo '<div class="grid-item">';
                        if ($row["gambar"]) {
                           echo '<img src="uploads/' . htmlspecialchars($row["gambar"]) . '" alt="' . htmlspecialchars($row["judul"]) . '">';
                        }
                        echo '<div class="grid-item-content">';
                        echo '<h3>' . htmlspecialchars($row["judul"]) . '</h3>';
                        echo '<p>' . substr(strip_tags($row["isi"]), 0, 100) . '...</p>';
                        echo '<small>' . htmlspecialchars($row["tanggal"]) . '</small>';
                        echo '</div>';
                        echo '</div>';
                        echo '</a>';
                    }
                } else {
                    echo "<p>Belum ada artikel untuk ditampilkan.</p>";
                }
            ?>
            </div>
        </section>
    </div>

    <script>
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.querySelector('.theme-switcher');
            body.classList.toggle('light-mode');
            body.classList.toggle('dark-mode');

            let theme = 'dark';
            if (body.classList.contains('light-mode')) {
                theme = 'light';
                themeIcon.textContent = '☀️';
            } else {
                themeIcon.textContent = '🌙';
            }
            localStorage.setItem('theme', theme);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            const body = document.body;
            const themeIcon = document.querySelector('.theme-switcher');

            if (savedTheme === 'light') {
                body.classList.remove('dark-mode');
                body.classList.add('light-mode');
                themeIcon.textContent = '☀️';
            } else {
                body.classList.remove('light-mode');
                body.classList.add('dark-mode');
                themeIcon.textContent = '🌙';
            }
        });
    </script>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 800,
        once: true
      });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>
    <script>
        tsParticles.load("tsparticles", {
            fpsLimit: 60,
            interactivity: {
                events: {
                    onHover: {
                        enable: true,
                        mode: "grab"
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 140,
                        links: {
                            opacity: 1
                        }
                    }
                }
            },
            particles: {
                color: {
                    value: "#ffffff"
                },
                links: {
                    color: "#ffffff",
                    distance: 150,
                    enable: true,
                    opacity: 0.4,
                    width: 1
                },
                collisions: {
                    enable: false
                },
                move: {
                    direction: "none",
                    enable: true,
                    outModes: {
                        default: "bounce"
                    },
                    random: false,
                    speed: 2,
                    straight: false
                },
                number: {
                    density: {
                        enable: true,
                        area: 800
                    },
                    value: 80
                },
                opacity: {
                    value: 0.4
                },
                shape: {
                    type: "circle"
                },
                size: {
                    value: { min: 1, max: 3 }
                }
            },
            detectRetina: true
        });
    </script>

</body>
</html>