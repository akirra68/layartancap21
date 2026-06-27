<?php
include 'config/conn.php';
include 'template/header.php';

// ==========================================
// QUERY AGGREGATE FUNCTION
// ==========================================
$q_sum = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_bayar) AS Total_Pendapatan FROM transaksi"));
$q_avg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(total_bayar) AS Rata_Rata FROM transaksi"));
$q_max = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(total_bayar) AS Transaksi_Terbesar FROM transaksi"));
$q_min = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MIN(harga_tiket) AS Tiket_Termurah FROM jadwal_tayang"));
$q_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id_detail_fnb) AS Fnb_Terjual FROM detail_transaksi_fnb"));
?>

<div class="card-custom p-4 mb-4 bg-dark text-white">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1"><i class="fa-solid fa-chart-line me-2 text-info"></i> Pusat Laporan Manajerial</h4>
        </div>
        <button class="btn btn-outline-info" onclick="window.print()"><i class="fa-solid fa-print me-2"></i> Cetak Laporan</button>
    </div>
</div>

<h6 class="fw-bold text-muted mb-3"><i class="fa-solid fa-calculator me-2"></i> Ringkasan Aggregate</h6>
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="alert alert-success border-0 shadow-sm h-100">
            <h6 class="fw-bold">Pendapatan (SUM)</h6>
            <h4 class="mb-0 text-success">Rp <?= number_format($q_sum['Total_Pendapatan'] ?? 0, 0, ',', '.') ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-info border-0 shadow-sm h-100">
            <h6 class="fw-bold">Rata-rata Belanja (AVG)</h6>
            <h4 class="mb-0 text-info">Rp <?= number_format($q_avg['Rata_Rata'] ?? 0, 0, ',', '.') ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="alert alert-warning border-0 shadow-sm h-100">
            <h6 class="fw-bold">Transaksi Terbesar (MAX)</h6>
            <h4 class="mb-0 text-warning">Rp <?= number_format($q_max['Transaksi_Terbesar'] ?? 0, 0, ',', '.') ?></h4>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-secondary border-0 shadow-sm">
            <h6 class="fw-bold">Tiket Termurah Aktif (MIN)</h6>
            <h4 class="mb-0 text-secondary">Rp <?= number_format($q_min['Tiket_Termurah'] ?? 0, 0, ',', '.') ?></h4>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-primary border-0 shadow-sm">
            <h6 class="fw-bold">Item F&B Terjual (COUNT)</h6>
            <h4 class="mb-0 text-primary"><?= $q_count['Fnb_Terjual'] ?? 0 ?> Item</h4>
        </div>
    </div>
</div>

<div class="card-custom p-4">
    <h6 class="fw-bold text-muted mb-4"><i class="fa-solid fa-table me-2"></i> Detail Laporan Manajerial Bioskop</h6>

    <ul class="nav nav-pills mb-4" id="reportTabs" role="tablist" style="font-size: 0.95rem;">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#lap1">Tren Harian</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#lap2">Box Office Film</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#lap3">Penjualan F&B</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#lap4">Audit Kasir</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#lap5">Analisis Member</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#lap6">Metode Pembayaran</button></li>
    </ul>

    <div class="tab-content" id="reportTabsContent">

        <!-- Tab 1: Tren Harian -->
        <div class="tab-pane fade show active" id="lap1">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal Operasional</th>
                        <th>Volume Transaksi</th>
                        <th>Total Omzet Harian (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q1 = mysqli_query($conn, "SELECT DATE(tanggal_transaksi) AS Tgl, COUNT(no_struk) AS Jml, SUM(total_bayar) AS Total FROM transaksi GROUP BY DATE(tanggal_transaksi) ORDER BY Tgl DESC");
                    while ($row = mysqli_fetch_assoc($q1)) echo "<tr><td>{$row['Tgl']}</td><td>{$row['Jml']} Transaksi</td><td class='fw-bold text-success'>Rp " . number_format($row['Total'], 0, ',', '.') . "</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Box Office Film -->
        <div class="tab-pane fade" id="lap2">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Judul Film</th>
                        <th>Rating Usia</th>
                        <th>Jumlah Tiket Terjual</th>
                        <th>Total Gross Revenue (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q2 = mysqli_query($conn, "SELECT f.judul_film, f.rating_usia, COUNT(dt.id_detail_tiket) AS Tiket, SUM(j.harga_tiket) AS Revenue FROM detail_transaksi_tiket dt JOIN jadwal_tayang j ON dt.id_jadwal = j.id_jadwal JOIN master_film f ON j.id_film = f.id_film GROUP BY f.id_film ORDER BY Revenue DESC");
                    while ($row = mysqli_fetch_assoc($q2)) echo "<tr><td class='fw-bold'>{$row['judul_film']}</td><td><span class='badge bg-warning text-dark'>{$row['rating_usia']}</span></td><td>{$row['Tiket']} Tiket</td><td class='fw-bold text-success'>Rp " . number_format($row['Revenue'], 0, ',', '.') . "</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Penjualan F&B -->
        <div class="tab-pane fade" id="lap3">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Komoditas F&B</th>
                        <th>Kuantitas Terjual</th>
                        <th>Total Omzet Penjualan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q3 = mysqli_query($conn, "SELECT p.nama_produk_fnb, SUM(d.qty_fnb) AS Qty, SUM(d.subtotal_fnb) AS Omzet FROM detail_transaksi_fnb d JOIN master_produk_fnb p ON d.id_produk_fnb = p.id_produk_fnb GROUP BY p.id_produk_fnb ORDER BY Qty DESC");
                    while ($row = mysqli_fetch_assoc($q3)) echo "<tr><td>{$row['nama_produk_fnb']}</td><td>{$row['Qty']} Pcs</td><td class='fw-bold text-success'>Rp " . number_format($row['Omzet'], 0, ',', '.') . "</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Audit Kasir -->
        <div class="tab-pane fade" id="lap4">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Staff Kasir</th>
                        <th>Jumlah Nota Dilayani</th>
                        <th>Total Dana Masuk Laci (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q4 = mysqli_query($conn, "SELECT k.nama_karyawan, COUNT(t.no_struk) AS Nota, SUM(t.total_bayar) AS Total FROM master_karyawan k JOIN transaksi t ON k.id_karyawan = t.id_karyawan GROUP BY k.id_karyawan ORDER BY Total DESC");
                    while ($row = mysqli_fetch_assoc($q4)) echo "<tr><td><i class='fa-solid fa-user-tie me-2'></i>{$row['nama_karyawan']}</td><td>{$row['Nota']} Struk</td><td class='fw-bold text-success'>Rp " . number_format($row['Total'], 0, ',', '.') . "</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 5: Analisis Member -->
        <div class="tab-pane fade" id="lap5">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Identitas Member</th>
                        <th>Email</th>
                        <th>Frekuensi Kunjungan</th>
                        <th>Total Belanja (Rp)</th>
                        <th>Saldo Poin Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q5 = mysqli_query($conn, "SELECT p.nama_pelanggan, p.email, COUNT(t.no_struk) AS Jml, SUM(t.total_bayar) AS Total, p.poin_member FROM transaksi t JOIN master_pelanggan p ON t.id_pelanggan = p.id_pelanggan GROUP BY p.id_pelanggan ORDER BY Total DESC");
                    while ($row = mysqli_fetch_assoc($q5)) echo "<tr><td class='fw-bold'>{$row['nama_pelanggan']}</td><td>{$row['email']}</td><td>{$row['Jml']} Kunjungan Fisik</td><td class='text-success fw-bold'>Rp " . number_format($row['Total'], 0, ',', '.') . "</td><td><span class='badge bg-primary rounded-pill'>{$row['poin_member']} Poin</span></td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Tab 6: Keuangan (Metode Bayar) -->
        <div class="tab-pane fade" id="lap6">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <th>Kluster</th>
                        <th>Frekuensi Pemakaian</th>
                        <th>Total Likuiditas Masuk (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q6 = mysqli_query($conn, "SELECT m.nama_metode_pembayaran, m.tipe_pembayaran, COUNT(t.no_struk) AS Jml, SUM(t.total_bayar) AS Total FROM transaksi t JOIN master_metode_pembayaran m ON t.id_metode_pembayaran = m.id_metode_pembayaran GROUP BY m.id_metode_pembayaran ORDER BY Total DESC");
                    while ($row = mysqli_fetch_assoc($q6)) echo "<tr><td class='fw-bold'>{$row['nama_metode_pembayaran']}</td><td><span class='badge bg-info text-dark'>{$row['tipe_pembayaran']}</span></td><td>Digunakan {$row['Jml']} Kali</td><td class='fw-bold text-success'>Rp " . number_format($row['Total'], 0, ',', '.') . "</td></tr>";
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<?php include 'template/footer.php'; ?>