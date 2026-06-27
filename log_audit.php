<?php
include 'config/conn.php';
include 'template/header.php';
?>
<div class="card-custom p-4">
    <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fa-solid fa-shield-halved me-2 text-primary"></i> Audit Riwayat</h5>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-secondary text-white">
                <tr>
                    <th>ID Audit</th>
                    <th>No Struk (Referensi)</th>
                    <th>Waktu Aksi</th>
                    <th>Jenis Aksi</th>
                    <th>Pengguna DB</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM log_audit_transaksi ORDER BY waktu_aksi DESC");
                if (mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>";
                        echo "<td>" . $row['id_audit'] . "</td>";
                        echo "<td><span class='badge bg-info text-dark'>" . $row['no_struk_referensi'] . "</span></td>";
                        echo "<td>" . $row['waktu_aksi'] . "</td>";
                        echo "<td><span class='badge bg-success'>" . $row['jenis_aksi'] . "</span></td>";
                        echo "<td><code>" . $row['pengguna_db'] . "</code></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>Log audit masih kosong. Silakan lakukan transaksi di menu Kasir.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'template/footer.php'; ?>