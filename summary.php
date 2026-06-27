<?php
include 'config/conn.php';
include 'template/header.php';
?>
<div class="card-custom p-4">
    <h5 class="fw-bold border-bottom pb-3 mb-4"><i class="fa-solid fa-arrows-spin me-2 text-primary"></i> Rekapitulasi Omzet Tiket Film</h5>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Judul Film</th>
                    <th>Total Omzet Tiket (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_cursor = mysqli_query($conn, "CALL sp_generate_laporan_film()");

                if (mysqli_num_rows($query_cursor) > 0) {
                    while ($row = mysqli_fetch_assoc($query_cursor)) {
                        echo "<tr>";
                        echo "<td>" . $row['Judul Film'] . "</td>";
                        echo "<td>Rp " . number_format($row['Total Omzet Tiket'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2' class='text-center'>Belum ada data transaksi.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'template/footer.php'; ?>