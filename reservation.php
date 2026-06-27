<?php
include 'config/conn.php';
include 'template/header.php';

$msg = "";

// CHECKOUT BUTTON ACTION
if (isset($_POST['submit'])) {
    $no_struk = "TRX-" . date('YmdHis');
    $id_karyawan = $_POST['id_karyawan'];
    $id_pelanggan = $_POST['id_pelanggan'] != '' ? $_POST['id_pelanggan'] : "NULL";
    $id_metode = $_POST['id_metode'];
    $id_promo = $_POST['id_promo'] != '' ? $_POST['id_promo'] : "NULL";
    $id_jadwal = $_POST['id_jadwal'];
    $id_detail_kursi = $_POST['id_detail_kursi'];
    $total_bayar = $_POST['total_bayar'];

    mysqli_begin_transaction($conn);

    try {
        // 1. TCL LOCKING
        $cek_kursi = mysqli_query($conn, "SELECT status_ketersediaan FROM detail_kursi_jadwal WHERE id_detail_kursi = $id_detail_kursi FOR UPDATE");
        $data_kursi = mysqli_fetch_assoc($cek_kursi);

        if ($data_kursi['status_ketersediaan'] == 'Isi') {
            throw new Exception("Kursi sudah dipesan oleh kasir lain! (Double Booking Dicegah)");
        }

        // 2. CALL STORED PROCEDURE
        $call_sp = mysqli_query($conn, "CALL sp_tambah_transaksi('$no_struk', $id_karyawan, $id_pelanggan, $id_metode, $id_promo, $total_bayar)");
        if (!$call_sp) throw new Exception("Gagal Stored Procedure: " . mysqli_error($conn));

        // 3. TRIGGER 1 (Insert Detail)
        $insert_detail = mysqli_query($conn, "INSERT INTO detail_transaksi_tiket (no_struk, id_jadwal, id_detail_kursi) VALUES ('$no_struk', $id_jadwal, $id_detail_kursi)");
        if (!$insert_detail) throw new Exception("Gagal insert detail tiket.");

        // 4. PEMBUKTIAN FUNCTION & LOGIKA MEMBER
        // Hitung Diskon
        $q_promo = mysqli_query($conn, "SELECT fn_hitung_potongan($id_promo) AS diskon");
        $nominal_diskon = mysqli_fetch_assoc($q_promo)['diskon'];

        // Logika Poin Cerdas (Hanya untuk Member)
        $teks_poin = "<i>Bukan Member (0 Poin)</i>";

        if ($id_pelanggan != "NULL") {
            // Panggil Function 2 jika dia member
            $q_poin = mysqli_query($conn, "SELECT fn_hitung_bonus_poin($total_bayar) AS poin");
            $dapat_poin = mysqli_fetch_assoc($q_poin)['poin'];

            // Simpan poin tersebut ke akun member!
            mysqli_query($conn, "UPDATE master_pelanggan SET poin_member = poin_member + $dapat_poin WHERE id_pelanggan = $id_pelanggan");

            $teks_poin = "<b>$dapat_poin Poin</b> (Berhasil ditambahkan ke akun)";
        }

        // 5. TCL COMMIT
        mysqli_commit($conn);

        $msg = "<div class='alert alert-success border-0 shadow-sm'>
                    <h6 class='fw-bold mb-2'><i class='fa-solid fa-check-circle me-2'></i> TRANSAKSI BERHASIL</h6>
                    No Struk: <b>$no_struk</b><br>
                    <hr class='my-2'>
                    <b>Rincian:</b><br>
                    • Potongan Promo: <b>Rp " . number_format($nominal_diskon, 0, ',', '.') . "</b><br>
                    • Bonus Loyalti: $teks_poin
                  </div>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $msg = "<div class='alert alert-danger border-0 shadow-sm'><i class='fa-solid fa-triangle-exclamation me-2'></i> <b>ROLLBACK:</b> " . $e->getMessage() . "</div>";
    }
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card-custom p-4">
            <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fa-solid fa-desktop me-2 text-primary"></i> Kasir Tiket</h5>
            <?= $msg; ?>
            <form action="" method="POST">

                <div class="row bg-light p-3 rounded mb-4 border">
                    <div class="col-md-12 mb-3">
                        <label class="form-label text-muted fw-bold">Pilih Film</label>
                        <select name="id_jadwal" id="jadwal" class="form-select" required onchange="autoCalc()">
                            <option value="" data-harga="0">-- Klik untuk memilih film --</option>
                            <?php
                            $q_jadwal = mysqli_query($conn, "SELECT j.id_jadwal, f.judul_film, j.jam_mulai, j.harga_tiket FROM jadwal_tayang j JOIN master_film f ON j.id_film = f.id_film");
                            while ($j = mysqli_fetch_assoc($q_jadwal)) {
                                echo "<option value='{$j['id_jadwal']}' data-harga='{$j['harga_tiket']}'>{$j['judul_film']} - Jam {$j['jam_mulai']} (Harga: Rp " . number_format($j['harga_tiket'], 0, ',', '.') . ")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-bold">Pilih Kursi</label>
                        <select name="id_detail_kursi" class="form-select" required>
                            <option value="">-- Klik untuk memilih kursi --</option>
                            <?php
                            $q_kursi = mysqli_query($conn, "SELECT dk.id_detail_kursi, k.kode_kursi FROM detail_kursi_jadwal dk JOIN master_kursi k ON dk.id_kursi = k.id_kursi WHERE dk.status_ketersediaan = 'Kosong'");
                            while ($k = mysqli_fetch_assoc($q_kursi)) {
                                echo "<option value='{$k['id_detail_kursi']}'>Kursi {$k['kode_kursi']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-bold">Metode Pembayaran</label>
                        <select name="id_metode" class="form-select" required>
                            <?php
                            $q_metode = mysqli_query($conn, "SELECT * FROM master_metode_pembayaran");
                            while ($m = mysqli_fetch_assoc($q_metode)) echo "<option value='{$m['id_metode_pembayaran']}'>{$m['nama_metode_pembayaran']}</option>";
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-bold">Member Pelanggan</label>
                        <select name="id_pelanggan" id="pelanggan" class="form-select" onchange="autoCalc()">
                            <option value="">-- Bukan Member (Guest) --</option>
                            <?php
                            $q_pelanggan = mysqli_query($conn, "SELECT * FROM master_pelanggan");
                            while ($p = mysqli_fetch_assoc($q_pelanggan)) echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']}</option>";
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-bold">Promo</label>
                        <select name="id_promo" id="promo" class="form-select" onchange="autoCalc()">
                            <option value="" data-potongan="0">-- Tanpa Promo --</option>
                            <?php
                            $q_promo = mysqli_query($conn, "SELECT * FROM master_promo");
                            while ($pr = mysqli_fetch_assoc($q_promo)) {
                                echo "<option value='{$pr['id_promo']}' data-potongan='{$pr['potongan_harga']}'>{$pr['nama_promo']} (-Rp " . number_format($pr['potongan_harga'], 0, ',', '.') . ")</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">Kasir</label>
                    <select name="id_karyawan" class="form-select border-primary" required>
                        <?php
                        $q_kasir = mysqli_query($conn, "SELECT id_karyawan, nama_karyawan FROM master_karyawan WHERE status_aktif = 1");
                        while ($ksr = mysqli_fetch_assoc($q_kasir)) {
                            echo "<option value='{$ksr['id_karyawan']}'>{$ksr['nama_karyawan']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="alert alert-info border-info d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">Ringkasan Transaksi</h6>
                        <span class="text-success fw-bold" id="info_potongan"><i class="fa-solid fa-tags"></i> Potongan: Rp 0</span> |
                        <span class="text-primary fw-bold" id="info_poin"><i class="fa-solid fa-star"></i> Bukan Member: 0 Poin</span>
                    </div>
                    <div class="text-end">
                        <span class="text-muted text-sm d-block">Total Bersih (Rp)</span>
                        <h2 class="mb-0 fw-bold text-danger" id="label_total">Rp 0</h2>
                        <input type="hidden" name="total_bayar" id="input_total" value="0">
                    </div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary w-100 fw-bold py-3 fs-5"><i class="fa-solid fa-check-double me-2"></i> Konfirmasi & Checkout Tiket</button>
            </form>
        </div>
    </div>

</div>

<script>
    function autoCalc() {
        try {
            let selectJadwal = document.getElementById('jadwal');
            let selectPromo = document.getElementById('promo');
            let selectPelanggan = document.getElementById('pelanggan'); 

            let optionJadwal = selectJadwal.options[selectJadwal.selectedIndex];
            let optionPromo = selectPromo.options[selectPromo.selectedIndex];
            let idPelanggan = selectPelanggan.value;

            let harga = optionJadwal ? parseInt(optionJadwal.getAttribute('data-harga')) : 0;
            let potongan = optionPromo ? parseInt(optionPromo.getAttribute('data-potongan')) : 0;

            if (isNaN(harga)) harga = 0;
            if (isNaN(potongan)) potongan = 0;

            let total = harga - potongan;
            if (total < 0) total = 0;

            let poin = 0;
            let teksPoin = "<i class='fa-solid fa-star'></i> Bukan Member: 0 Poin";

            if (idPelanggan !== "") {
                poin = Math.floor(total / 10000);
                teksPoin = "<i class='fa-solid fa-star'></i> Estimasi Bonus: " + poin + " Poin";
            }

            document.getElementById('label_total').innerHTML = "Rp " + total.toLocaleString('id-ID');
            document.getElementById('info_potongan').innerHTML = "<i class='fa-solid fa-tags'></i> Potongan: Rp " + potongan.toLocaleString('id-ID');
            document.getElementById('info_poin').innerHTML = teksPoin; // Menyesuaikan dengan status member

            document.getElementById('input_total').value = total;
        } catch (error) {
            console.error("Gagal menghitung: ", error);
        }
    }

    document.addEventListener("DOMContentLoaded", autoCalc);
</script>

<?php include 'template/footer.php'; ?>