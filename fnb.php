<?php
include 'config/conn.php';
include 'template/header.php';

$pesan = "";

// ==========================================
// QUERY FOR F&B SELLING
// ==========================================
if (isset($_POST['submit_fnb'])) {
    $no_struk = "FNB-" . date('YmdHis');
    $id_produk = $_POST['id_produk'];
    $qty = $_POST['qty'];
    $subtotal = $_POST['subtotal'];

    mysqli_begin_transaction($conn);
    try {
        $q_cek_stok = mysqli_query($conn, "
            SELECT IFNULL(SUM(CASE WHEN jenis_perubahan = 'Masuk' THEN jumlah_barang ELSE -jumlah_barang END), 0) AS stok_riil 
            FROM log_stok_fnb 
            WHERE id_produk_fnb = $id_produk
        ");
        $data_stok = mysqli_fetch_assoc($q_cek_stok);
        $stok_tersedia = $data_stok['stok_riil'];

        if ($qty > $stok_tersedia) {
            throw new Exception("Transaction Rejected! Insufficient stock. The current remaining stock in the warehouse is only <b>$stok_tersedia Pcs</b>.");
        }

        $query_trx = mysqli_query($conn, "INSERT INTO transaksi (no_struk, tanggal_transaksi, total_bayar, id_karyawan, id_metode_pembayaran) VALUES ('$no_struk', NOW(), $subtotal, 1, 1)");
        $query_detail = mysqli_query($conn, "INSERT INTO detail_transaksi_fnb (no_struk, id_produk_fnb, qty_fnb, subtotal_fnb) VALUES ('$no_struk', $id_produk, $qty, $subtotal)");

        $keterangan = "Terjual di Kasir (Ref: $no_struk)";
        $query_log = mysqli_query($conn, "INSERT INTO log_stok_fnb (id_produk_fnb, tanggal_log, jenis_perubahan, jumlah_barang, keterangan) VALUES ($id_produk, NOW(), 'Keluar', $qty, '$keterangan')");

        if ($query_trx && $query_detail && $query_log) {
            mysqli_commit($conn);
            $pesan = "<div class='alert alert-success border-0 shadow-sm'><i class='fa-solid fa-check-circle me-2'></i> Sale Successful! Receipt Number: <b>$no_struk</b>.</div>";
        } else {
            throw new Exception(mysqli_error($conn));
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $pesan = "<div class='alert alert-danger border-0 shadow-sm'><i class='fa-solid fa-triangle-exclamation me-2'></i> <b>Validation Failed:</b> " . $e->getMessage() . "</div>";
    }
}

// ==========================================
// QUERY FOR F&B RESTOCK
// ==========================================
if (isset($_POST['submit_restock'])) {
    $id_produk = $_POST['id_produk_restock'];
    $jumlah = $_POST['jumlah_restock'];
    $keterangan = $_POST['keterangan_restock'];

    $call_sp2 = mysqli_query($conn, "CALL sp_restock_fnb($id_produk, $jumlah, '$keterangan')");
    if ($call_sp2) {
        $pesan = "<div class='alert alert-info border-0 shadow-sm'><i class='fa-solid fa-box text-primary me-2'></i> <b>Restock Successful!</b>.</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Gagal SP: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="row">
    <div class="col-lg-5">
        <?= $pesan; ?>

        <div class="card-custom p-4 mb-4">
            <h5 class="fw-bold border-bottom pb-3 mb-3"><i class="fa-solid fa-burger me-2 text-warning"></i> Kasir Concession (F&B)</h5>
            <form action="" method="POST">
                <div class="mb-2">
                    <label class="form-label text-muted small fw-bold">Pilih Produk</label>
                    <!-- PERBAIKAN 1: Menambahkan id dan onchange -->
                    <select name="id_produk" id="pilih_fnb" class="form-select form-select-sm" required onchange="hitungSubtotal()">
                        <option value="">-- Pilih Menu Makanan --</option>
                        <?php
                        $q_prod = mysqli_query($conn, "
                            SELECT p.id_produk_fnb, p.nama_produk_fnb, p.harga_satuan_fnb,
                            IFNULL(SUM(CASE WHEN l.jenis_perubahan = 'Masuk' THEN l.jumlah_barang ELSE -l.jumlah_barang END), 0) AS sisa_stok
                            FROM master_produk_fnb p
                            LEFT JOIN log_stok_fnb l ON p.id_produk_fnb = l.id_produk_fnb
                            GROUP BY p.id_produk_fnb
                        ");
                        while ($row_p = mysqli_fetch_assoc($q_prod)) {
                            echo "<option value='{$row_p['id_produk_fnb']}' data-harga='{$row_p['harga_satuan_fnb']}'>{$row_p['nama_produk_fnb']} (Stok: {$row_p['sisa_stok']} Pcs) - Rp " . number_format($row_p['harga_satuan_fnb'], 0, ',', '.') . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small fw-bold">Qty (Jumlah Beli)</label>
                        <!-- PERBAIKAN 3: Menghapus min="1" yang dobel -->
                        <input type="number" name="qty" id="input_qty" class="form-control form-control-sm" min="1" value="1" required oninput="hitungSubtotal()">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small fw-bold">Subtotal (Rp)</label>
                        <input type="number" name="subtotal" id="input_subtotal" class="form-control form-control-sm bg-light fw-bold text-success" value="0" readonly required>
                    </div>
                </div>
                <button type="submit" name="submit_fnb" class="btn btn-warning btn-sm w-100 fw-bold text-dark"><i class="fa-solid fa-sync me-1"></i> Proses Penjualan F&B</button>
            </form>
        </div>

        <div class="card-custom p-4 mb-4 border border-primary">
            <h5 class="fw-bold border-bottom pb-3 mb-3 text-primary"><i class="fa-solid fa-truck-ramp-box me-2"></i> Restock F&B</h5>
            <form action="" method="POST">
                <div class="mb-2">
                    <label class="form-label text-muted small fw-bold">Pilih Produk Untuk Restock</label>
                    <select name="id_produk_restock" class="form-select form-select-sm" required>
                        <?php
                        $q_prod2 = mysqli_query($conn, "SELECT id_produk_fnb, nama_produk_fnb FROM master_produk_fnb");
                        while ($row_p2 = mysqli_fetch_assoc($q_prod2)) {
                            echo "<option value='{$row_p2['id_produk_fnb']}'>{$row_p2['nama_produk_fnb']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label text-muted small fw-bold">Jumlah Restock</label>
                    <input type="number" min="1" name="jumlah_restock" class="form-control form-control-sm" placeholder="Contoh: 50" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Catatan / Keterangan</label>
                    <input type="text" name="keterangan_restock" class="form-control form-control-sm" placeholder="Misal: Restock Gudang Utama" required>
                </div>
                <button type="submit" name="submit_restock" class="btn btn-primary btn-sm w-100 fw-bold"><i class="fa-solid fa-sync me-1"></i> Proses Restock F&B</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-custom p-4 h-100">
            <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fa-solid fa-boxes-stacked me-2 text-secondary"></i> Riwayat Stok F&B</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-sm" style="font-size: 0.85rem;">
                    <thead class="table-dark text-muted">
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th>Nama Produk</th>
                            <th>Jenis</th>
                            <th class="text-center">Qty</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_log = mysqli_query($conn, "
                            SELECT l.*, p.nama_produk_fnb 
                            FROM log_stok_fnb l
                            JOIN master_produk_fnb p ON l.id_produk_fnb = p.id_produk_fnb
                            ORDER BY l.id_log_stok DESC LIMIT 8
                        ");
                        if (mysqli_num_rows($query_log) > 0) {
                            while ($row = mysqli_fetch_assoc($query_log)) {
                                $badge = $row['jenis_perubahan'] == 'Masuk' ? 'bg-success' : 'bg-danger';

                                echo "<tr>";
                                echo "<td class='text-muted small'>#" . $row['id_log_stok'] . "</td>";
                                echo "<td><small>" . date('d/m/Y H:i', strtotime($row['tanggal_log'])) . "</small></td>";

                                echo "<td class='fw-bold text-dark'>" . $row['nama_produk_fnb'] . "</td>";

                                echo "<td><span class='badge {$badge}'>" . $row['jenis_perubahan'] . "</span></td>";
                                echo "<td class='text-center fw-bold'>" . $row['jumlah_barang'] . "</td>";
                                echo "<td><small class='text-muted'>" . $row['keterangan'] . "</small></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted py-4'><i class='fa-solid fa-box-open me-2 text-muted mb-2 fs-3 d-block'></i>There has been no movement in stock levels yet.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function hitungSubtotal() {
        let selectFnb = document.getElementById('pilih_fnb');
        let inputQty = document.getElementById('input_qty').value;
        let inputSubtotal = document.getElementById('input_subtotal');

        let hargaItem = 0;
        if (selectFnb.selectedIndex > 0) {
            hargaItem = selectFnb.options[selectFnb.selectedIndex].getAttribute('data-harga');
        }

        let total = parseInt(hargaItem) * parseInt(inputQty);

        if (isNaN(total)) {
            total = 0;
        }

        inputSubtotal.value = total;
    }

    window.onload = hitungSubtotal;
</script>

<?php include 'template/footer.php'; ?>