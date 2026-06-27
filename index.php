<?php
include 'config/conn.php';
include 'template/header.php';

// ==============================================================
// AGGREGATE DATA QUERIES
// ==============================================================
$q_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM transaksi"));
$pendapatan = $q_pendapatan['total'] ?? 0;

$q_tiket = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id_detail_tiket) as total FROM detail_transaksi_tiket"));
$total_tiket = $q_tiket['total'] ?? 0;

$q_film_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT id_film) as aktif FROM jadwal_tayang"));
$film_aktif = $q_film_aktif['aktif'] ?? 0;
?>

<div class="card-custom p-4 mb-4 border-0" style="background: linear-gradient(135deg, #0b2240, #1d3557); color: white;">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1">Selamat Datang di Command Center LAYARTANCAP21</h4>
            <p class="mb-0 opacity-75">Pusat Informasi Operasional dan Pemantauan Transaksi Real-time.</p>
        </div>
        <div class="text-end d-none d-md-block">
            <h6 class="mb-0 fw-bold" id="live-clock"><?= date('l, d F Y, h:i:s A') ?></h6>
            <small class="opacity-75"><i class="fa-regular fa-clock me-1"></i> Sistem Aktif & Terhubung</small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-custom p-4 d-flex justify-content-between align-items-center h-100 border-bottom border-primary border-4">
            <div>
                <p class="text-muted mb-1 fw-bold text-uppercase" style="font-size: 0.8rem;">Total Tiket Terjual</p>
                <h2 class="fw-bold mb-0 text-dark"><?= number_format($total_tiket, 0, ',', '.') ?> <span class="fs-6 text-muted fw-normal">Tiket</span></h2>
            </div>
            <div class="icon-box shadow-sm text-white rounded text-center d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: linear-gradient(135deg, #3b82f6, #2563eb);">
                <i class="fa-solid fa-ticket fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom p-4 d-flex justify-content-between align-items-center h-100 border-bottom border-success border-4">
            <div>
                <p class="text-muted mb-1 fw-bold text-uppercase" style="font-size: 0.8rem;">Total Pendapatan Kotor</p>
                <h2 class="fw-bold mb-0 text-success">Rp <?= number_format($pendapatan, 0, ',', '.') ?></h2>
            </div>
            <div class="icon-box shadow-sm text-white rounded text-center d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669);">
                <i class="fa-solid fa-sack-dollar fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-custom p-4 d-flex justify-content-between align-items-center h-100 border-bottom border-warning border-4">
            <div>
                <p class="text-muted mb-1 fw-bold text-uppercase" style="font-size: 0.8rem;">Film Tayang (Active)</p>
                <h2 class="fw-bold mb-0 text-dark"><?= $film_aktif ?> <span class="fs-6 text-muted fw-normal">Film</span></h2>
            </div>
            <div class="icon-box shadow-sm text-white rounded text-center d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="fa-solid fa-video fs-4"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-custom p-4 h-100">
            <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fa-solid fa-bolt me-2 text-warning"></i> Quick Access</h5>

            <div class="d-grid gap-3">
                <a href="reservasi.php" class="btn btn-outline-primary text-start p-3 fw-bold d-flex align-items-center rounded-3">
                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;"><i class="fa-solid fa-desktop"></i></div>
                    <div>
                        <div class="fs-6">Buka Menu Kasir Tiket</div>
                        <small class="text-muted fw-normal">Menu pemesanan / reservasi tiket film.</small>
                    </div>
                </a>

                <a href="fnb.php" class="btn btn-outline-warning text-start p-3 fw-bold d-flex align-items-center rounded-3">
                    <div class="bg-warning text-dark rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;"><i class="fa-solid fa-burger"></i></div>
                    <div>
                        <div class="fs-6 text-dark">Buka Kasir Concession (F&B)</div>
                        <small class="text-muted fw-normal">Menu Penjualan makanan dan minuman serta pemantauan stok.</small>
                    </div>
                </a>

                <a href="kelola_data.php" class="btn btn-outline-secondary text-start p-3 fw-bold d-flex align-items-center rounded-3">
                    <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;"><i class="fa-solid fa-database"></i></div>
                    <div>
                        <div class="fs-6">Kelola Data Master Film</div>
                        <small class="text-muted fw-normal">Menu untuk mengelola data film yang tersedia.</small>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-custom p-4 h-100">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-money-bill-transfer me-2 text-success"></i> Aktivitas Transaksi Terakhir</h5>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Live Feed <i class="fa-solid fa-circle-dot fa-fade ms-1"></i></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted" style="font-size: 0.85rem;">
                        <tr>
                            <th>No. Struk</th>
                            <th>Waktu Transaksi</th>
                            <th>Metode</th>
                            <th class="text-end">Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Menampilkan 5 transaksi paling baru
                        $q_recent = mysqli_query($conn, "
                            SELECT t.no_struk, t.tanggal_transaksi, t.total_bayar, m.nama_metode_pembayaran 
                            FROM transaksi t 
                            JOIN master_metode_pembayaran m ON t.id_metode_pembayaran = m.id_metode_pembayaran 
                            ORDER BY t.tanggal_transaksi DESC LIMIT 5
                        ");

                        if (mysqli_num_rows($q_recent) > 0) {
                            while ($r = mysqli_fetch_assoc($q_recent)) {
                                echo "<tr>";
                                echo "<td class='fw-bold text-primary'>" . $r['no_struk'] . "</td>";
                                echo "<td><small>" . date('d M Y, H:i', strtotime($r['tanggal_transaksi'])) . "</small></td>";
                                echo "<td><span class='badge bg-light text-dark border'>" . $r['nama_metode_pembayaran'] . "</span></td>";
                                echo "<td class='text-end fw-bold'>Rp " . number_format($r['total_bayar'], 0, ',', '.') . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted py-4'>Belum ada aktivitas transaksi hari ini.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    setInterval(function() {
        let now = new Date();
        let days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        let months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        let dayName = days[now.getDay()];
        let day = String(now.getDate()).padStart(2, '0');
        let monthName = months[now.getMonth()];
        let year = now.getFullYear();

        let hours = now.getHours();
        let minutes = String(now.getMinutes()).padStart(2, '0');
        let seconds = String(now.getSeconds()).padStart(2, '0');
        let ampm = hours >= 12 ? 'PM' : 'AM';

        hours = hours % 12;
        hours = hours ? hours : 12;
        hours = String(hours).padStart(2, '0');

        let currentTime = `${dayName}, ${day} ${monthName} ${year}, ${hours}:${minutes}:${seconds} ${ampm}`;
        document.getElementById('live-clock').innerText = currentTime;
    }, 1000); // Berdetak setiap 1000 milidetik (1 detik)
</script>

<?php include 'template/footer.php'; ?>