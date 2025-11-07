<?= $this->extend('layouts/pengguna') ?>

<?= $this->section('title') ?>
Beranda
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    /* Section Background */
    .event-section {
        background: linear-gradient(to bottom, #d8e9ff, #ffffff);
        padding: 70px 0;
    }

    /* Event Grid */
    .event-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }

    /* Event Card Styling */
    .event-card {
        width: 320px;
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid #e4e9f2;
        display: flex;
        flex-direction: column;
        text-decoration: none !important;
        color: inherit;
        cursor: pointer;
    }

    .event-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.15);
    }

    /* PERBAIKAN: Gambar tidak terpotong */
    .event-card .card-img-container {
        height: 200px;
        width: 100%;
        overflow: hidden;
        position: relative;
        border-bottom: 3px solid #0d6efd;
    }

    .event-card .card-img-container img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* Ubah dari cover ke contain */
        object-position: center;
        background-color: #f8f9fa; /* Background untuk area kosong */
        transition: transform 0.3s ease;
    }

    .event-card:hover .card-img-container img {
        transform: scale(1.05);
    }

    .event-card .card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .event-card h5 {
        color: #0d6efd;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 8px;
    }

    .event-card p {
        font-size: 0.95rem;
        margin-bottom: 6px;
        color: #555;
    }

    .countdown-box {
        background: #ffffffd8;
        border: 2px solid #007bff2d;
        display: inline-block;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 1.05rem;
        color: #003366;
    }

    /* Fallback untuk gambar yang tidak ada */
    .event-card .card-img-container .no-image {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #0d6efd, #6c757d);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    /* Styling untuk link Google Maps */
    .google-maps-link {
        font-size: 0.85rem;
        padding: 2px 8px;
        border-radius: 4px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease;
    }

    .google-maps-link:hover {
        background-color: #e9ecef;
        text-decoration: none;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- HERO CAROUSEL -->
<div id="carouselHero" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-inner" style="height: 100vh;">
        <div class="carousel-item active h-100">
            <img src="<?= base_url('img/carousel/1.png') ?>" class="d-block w-100 h-100 object-fit-cover" alt="Slide 1">
        </div>
        <div class="carousel-item h-100">
            <img src="<?= base_url('img/carousel/2.png') ?>" class="d-block w-100 h-100 object-fit-cover" alt="Slide 2">
        </div>
        <div class="carousel-item h-100">
            <img src="<?= base_url('img/carousel/3.png') ?>" class="d-block w-100 h-100 object-fit-cover" alt="Slide 3">
        </div>
        <div class="carousel-item h-100">
            <img src="<?= base_url('img/carousel/4.png') ?>" class="d-block w-100 h-100 object-fit-cover" alt="Slide 4">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero" data-bs-slide="prev">
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselHero" data-bs-slide="next">
        <span class="visually-hidden">Next</span>
    </button>

    <div class="position-absolute top-50 start-50 translate-middle text-center text-white px-3 w-100 text-hero">
        <h1 class="fw-bold display-4 mb-3 text-shadow">Selamat Datang di Event Olahraga</h1>
        <p class="lead mb-4">Daftarkan dirimu sekarang dan ikuti berbagai event olahraga seru bersama kami.</p>
    </div>
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay"></div>
</div>

<!-- SECTION EVENT -->
<section class="event-section">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center text-primary">Daftar Event</h2>

        <!-- Form Pencarian -->
        <form action="<?= base_url('pengguna/event/search') ?>" method="get" class="d-flex justify-content-center mb-5">
            <div class="input-group w-50 shadow-sm">
                <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-lg"
                    placeholder="Cari event..." aria-label="Cari event">
                <button class="btn btn-primary btn-lg px-4" type="submit">Cari</button>
            </div>
        </form>

        <?php
        $tz = new \DateTimeZone('Asia/Jakarta');
        $now = new \DateTime('now', $tz);
        $nearestEvent = null;
        $nearestTime = null;
        if (!empty($events)) {
            foreach ($events as $ev) {
                if (!empty($ev['tanggal_event'])) {
                    try {
                        $eventDate = new \DateTime($ev['tanggal_event'], $tz);
                        if ($eventDate >= $now) {
                            $diff = $eventDate->getTimestamp() - $now->getTimestamp();
                            if ($nearestTime === null || $diff < $nearestTime) {
                                $nearestTime = $diff;
                                $nearestEvent = $ev;
                            }
                        }
                    } catch (\Exception $e) {
                    }
                }
            }
        }
        ?>

        <!-- Countdown -->
        <div class="text-center mb-5">
            <h4 class="fw-bold">
                <i class="fas fa-stopwatch text-danger me-2"></i>
                Event Terdekat:
                <?php if ($nearestEvent): ?>
                    <a href="<?= base_url('pengguna/pendaftaran?event_id=' . $nearestEvent['id']) ?>" class="text-decoration-none text-primary">
                        <?= esc($nearestEvent['nama_event']) ?>
                    </a>
                <?php else: ?>
                    <span class="text-muted">Belum ada event mendatang</span>
                <?php endif; ?>
            </h4>
            <div class="countdown-box mt-3">
                <span id="countdown">Memuat waktu...</span>
            </div>
        </div>

        <!-- Event Cards -->
        <div class="event-container">
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $ev): ?>
                    <?php
                    // Alamat lengkap untuk ditampilkan
                    $addressParts = array_filter([$ev['kelurahan'] ?? '', $ev['kecamatan'] ?? '', $ev['kabupaten'] ?? '', $ev['provinsi'] ?? '']);
                    $fullAddress = implode(', ', $addressParts);

                    // PERBAIKAN: Gunakan link langsung dari database jika tersedia
                    // Jika ada link Google Maps yang disimpan di database, gunakan itu
                    // Jika tidak, buat link dari koordinat atau alamat
                    $googleMapsLink = '';
                    
                    if (!empty($ev['lokasi']) && filter_var($ev['lokasi'], FILTER_VALIDATE_URL)) {
                        // Jika lokasi adalah URL Google Maps yang valid
                        $googleMapsLink = $ev['lokasi'];
                    } elseif (!empty($ev['latitude']) && !empty($ev['longitude'])) {
                        // Jika ada koordinat, buat link dari koordinat
                        $googleMapsLink = "https://www.google.com/maps/search/?api=1&query={$ev['latitude']},{$ev['longitude']}";
                    } elseif (!empty($fullAddress)) {
                        // Jika ada alamat, buat link dari alamat
                        $googleMapsLink = "https://www.google.com/maps/search/?api=1&query=" . urlencode($fullAddress);
                    } else {
                        $googleMapsLink = "#";
                    }

                    // Cek apakah gambar ada
                    $gambarPath = 'uploads/event/gambar/' . $ev['gambar'];
                    $gambarExists = !empty($ev['gambar']) && file_exists(FCPATH . $gambarPath);
                    ?>
                    <div class="event-card">
                        <a href="<?= base_url('pengguna/pendaftaran?event_id=' . $ev['id']) ?>">
                            <div class="card-img-container">
                                <?php if ($gambarExists): ?>
                                    <img src="<?= base_url($gambarPath) ?>" alt="<?= esc($ev['nama_event']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                                        <br>
                                        <span><?= esc($ev['nama_event']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="card-body">
                            <h5>
                                <a href="<?= base_url('pengguna/pendaftaran?event_id=' . $ev['id']) ?>" class="text-decoration-none text-primary">
                                    <?= esc($ev['nama_event']) ?>
                                </a>
                            </h5>
                            <p><i class="fas fa-calendar-alt text-primary me-2"></i><?= date('d M Y', strtotime($ev['tanggal_event'])) ?></p>
                            <p class="mb-1">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <?= esc($fullAddress) ?>
                            </p>
                            <?php if ($googleMapsLink !== '#'): ?>
                                <p class="mb-0">
                                    <a href="<?= $googleMapsLink ?>" target="_blank" class="text-decoration-none google-maps-link">
                                        <i class="fas fa-external-link-alt me-1"></i>
                                        Buka di Google Maps
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center">
                    <p class="text-muted">Belum ada event tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- COUNTDOWN SCRIPT -->
<script>
    const countdownEl = document.getElementById("countdown");
    const targetMs = <?= $nearestEvent ? strtotime($nearestEvent['tanggal_event']) * 1000 : 'null' ?>;

    if (!targetMs) {
        countdownEl.textContent = "Belum ada event mendatang";
    } else {
        const updateCountdown = () => {
            const now = Date.now();
            const distance = targetMs - now;
            if (distance <= 0) {
                countdownEl.textContent = "Event sudah dimulai";
                clearInterval(timer);
                return;
            }
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            countdownEl.textContent = `${days} Hari, ${hours} Jam, ${minutes} Menit, ${seconds} Detik`;
        };
        updateCountdown();
        const timer = setInterval(updateCountdown, 1000);
    }
</script>

<!-- NOTIFIKASI LOGIN BERHASIL -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cek jika ada session login_success
        const loginSuccess = <?= session()->getFlashdata('login_success') ? 'true' : 'false' ?>;
        const userName = "<?= session()->get('name') ?? 'Pengguna' ?>";

        if (loginSuccess) {
            Swal.fire({
                title: `Selamat Datang, ${userName}!`,
                text: 'Anda berhasil login ke sistem Event Olahraga.',
                icon: 'success',
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Lanjutkan',
                timer: 3000,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>