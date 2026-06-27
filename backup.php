<?php
include 'config/conn.php';

// =========================================================================
// BACKUP DB
// =========================================================================
if (isset($_GET['action']) && $_GET['action'] == 'unduh_backup') {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="db_cinema-lt21_backup_' . date('Ymd_His') . '.sql"');

    $output = "-- ======================================================\n";
    $output .= "-- AUTOMATIC DATABASE BACKUP - LAYARTANCAP21\n";
    $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $output .= "-- ======================================================\n\n";

    $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    $tables = array();
    $result = mysqli_query($conn, "SHOW TABLES");
    while ($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }

    // TABLE BACKUP
    foreach ($tables as $table) {
        $output .= "DROP TABLE IF EXISTS `$table`;\n";

        $row2 = mysqli_fetch_row(mysqli_query($conn, "SHOW CREATE TABLE `$table`"));
        $output .= $row2[1] . ";\n\n";

        $result_data = mysqli_query($conn, "SELECT * FROM `$table`");
        $num_fields = mysqli_num_fields($result_data);

        while ($row_data = mysqli_fetch_row($result_data)) {
            $output .= "INSERT INTO `$table` VALUES(";
            for ($j = 0; $j < $num_fields; $j++) {
                if (isset($row_data[$j])) {
                    $val = addslashes($row_data[$j]);
                    $val = str_replace("\n", "\\n", $val);
                    $output .= '"' . $val . '"';
                } else {
                    $output .= 'NULL';
                }
                if ($j < ($num_fields - 1)) {
                    $output .= ',';
                }
            }
            $output .= ");\n";
        }
        $output .= "\n";
    }

    // TRIGGER BACKUP
    $output .= "\n-- --------------------------------------------------------\n";
    $output .= "-- BACKUP TRIGGERS\n";
    $output .= "-- --------------------------------------------------------\n";
    $result_triggers = mysqli_query($conn, "SHOW TRIGGERS");
    if ($result_triggers) {
        while ($row_trigger = mysqli_fetch_assoc($result_triggers)) {
            $trigger_name = $row_trigger['Trigger'];
            $res_create = mysqli_query($conn, "SHOW CREATE TRIGGER `$trigger_name`");
            $create_row = mysqli_fetch_row($res_create);
            $output .= "DROP TRIGGER IF EXISTS `$trigger_name`;\n";
            $output .= "DELIMITER $$\n" . $create_row[2] . "$$\nDELIMITER ;\n\n";
        }
    }

    //  STORED PROCEDURE BACKUP
    $output .= "\n-- --------------------------------------------------------\n";
    $output .= "-- BACKUP STORED PROCEDURES\n";
    $output .= "-- --------------------------------------------------------\n";
    $result_procs = mysqli_query($conn, "SHOW PROCEDURE STATUS WHERE Db = '$db'");
    if ($result_procs) {
        while ($row_proc = mysqli_fetch_assoc($result_procs)) {
            $proc_name = $row_proc['Name'];
            $res_create = mysqli_query($conn, "SHOW CREATE PROCEDURE `$proc_name`");
            $create_row = mysqli_fetch_row($res_create);
            $output .= "DROP PROCEDURE IF EXISTS `$proc_name`;\n";
            $output .= "DELIMITER $$\n" . $create_row[2] . "$$\nDELIMITER ;\n\n";
        }
    }

    // FUCTION BACKUP
    $output .= "\n-- --------------------------------------------------------\n";
    $output .= "-- BACKUP FUNCTIONS\n";
    $output .= "-- --------------------------------------------------------\n";
    $result_funcs = mysqli_query($conn, "SHOW FUNCTION STATUS WHERE Db = '$db'");
    if ($result_funcs) {
        while ($row_func = mysqli_fetch_assoc($result_funcs)) {
            $func_name = $row_func['Name'];
            $res_create = mysqli_query($conn, "SHOW CREATE FUNCTION `$func_name`");
            $create_row = mysqli_fetch_row($res_create);
            $output .= "DROP FUNCTION IF EXISTS `$func_name`;\n";
            $output .= "DELIMITER $$\n" . $create_row[2] . "$$\nDELIMITER ;\n\n";
        }
    }

    $output .= "SET FOREIGN_KEY_CHECKS=1;\n";

    echo $output;
    exit;
}

// =========================================================================
// RESTORE DB
// =========================================================================
$pesan_restore = "";
if (isset($_POST['submit_restore'])) {
    if (isset($_FILES['file_sql']) && $_FILES['file_sql']['error'] == 0) {
        $file_path = $_FILES['file_sql']['tmp_name'];

        $sql_lines = file($file_path);
        $query_sekarang = '';
        $error_terjadi = false;

        $delimiter = ';';

        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

        foreach ($sql_lines as $line) {
            $trim_line = trim($line);

            if ($trim_line == '' || strpos($trim_line, '--') === 0 || strpos($trim_line, '/*') === 0) {
                continue;
            }

            if (preg_match('/^DELIMITER\s+(.+)$/i', $trim_line, $matches)) {
                $delimiter = $matches[1];
                continue;
            }

            $query_sekarang .= $line;
            if (substr(trim($query_sekarang), -strlen($delimiter)) === $delimiter) {

                $eksekusi_query = substr(trim($query_sekarang), 0, -strlen($delimiter));

                try {
                    mysqli_query($conn, $eksekusi_query);
                } catch (Exception $e) {
                    $error_terjadi = true;
                }

                $query_sekarang = '';
            }
        }

        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");

        if (!$error_terjadi) {
            $pesan_restore = "<div class='alert alert-success border-0 shadow-sm'><i class='fa-solid fa-circle-check me-2'></i><b>RESTORE SUCCESSFUL!</b> The entire database (DDL, DML, functions, triggers, stored procedures and cursors) has been successfully restored across all environments.</div>";
        } else {
            $pesan_restore = "<div class='alert alert-warning border-0 shadow-sm'><i class='fa-solid fa-triangle-exclamation me-2'></i>The restore is complete, but several queries have been detected as having failed or timed out.</div>";
        }
    } else {
        $pesan_restore = "<div class='alert alert-danger border-0 shadow-sm'>Failed to process the file. Please ensure the file is in a valid .sql format.</div>";
    }
}
include 'template/header.php';
?>

<div id="loadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15,23,42,0.95); z-index:9999; flex-direction:column; justify-content:center; align-items:center; backdrop-filter: blur(5px);">
    <div class="spinner-border text-info" style="width: 4rem; height: 4rem; margin-bottom: 20px;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <h3 class="text-white fw-bold mb-2">The system is currently restoring the database</h3>
    <p class="text-muted mb-4">Please do not close or refresh this page. This process may take a few moments...</p>

    <div class="progress w-50" style="height: 25px; border-radius: 15px; background-color: #1e293b;">
        <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-info fw-bold" role="progressbar" style="width: 0%; font-size: 1rem;">0%</div>
    </div>
</div>

<div class="card-custom p-4 mb-4 bg-dark text-white">
    <h4 class="fw-bold mb-1"><i class="fa-solid fa-server me-2 text-info"></i> Database Management</h4>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <?= $pesan_restore; ?>

        <div class="card-custom p-4 mb-4 border-start border-4 border-success">
            <h5 class="fw-bold text-success"><i class="fa-solid fa-cloud-arrow-down me-2"></i> Ekspor Database (Backup)</h5>
            <p class="text-muted text-sm">Klik tombol di bawah untuk mencadangkan seluruh struktur DDL dan DML data dari database <code>db_cinema</code> secara otomatis menjadi dokumen SQL utuh.</p>
            <a href="backup.php?action=unduh_backup" class="btn btn-success fw-bold px-4 py-2"><i class="fa-solid fa-download me-2"></i> Download File Backup (.sql)</a>
        </div>

        <div class="card-custom p-4 border-start border-4 border-danger">
            <h5 class="fw-bold text-danger"><i class="fa-solid fa-cloud-arrow-up me-2"></i> Impor Database (Restore)</h5>
            <p class="text-muted text-sm">Pilih file <code>.sql</code> hasil ekspor/backup untuk menulis ulang tabel dan memulihkan data yang rusak secara otomatis ke MySQL server.</p>
            <form action="" method="POST" enctype="multipart/form-data" onsubmit="jalankanLoading()">
                <div class="input-group mb-3">
                    <input type="file" name="file_sql" class="form-control" accept=".sql" required>
                    <button class="btn btn-danger fw-bold" type="submit" name="submit_restore"><i class="fa-solid fa-rotate-left me-1"></i> Restore</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-custom p-4 bg-light border">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-clipboard-check me-2 text-primary"></i> Daftar Seluruh Tabel</h5>

            <div style="max-height: 365px; overflow-y: auto;" class="border rounded bg-white p-2">
                <ul class="list-group list-group-flush small">
                    <?php
                        $tabel_wajib = [
                            'master_film',
                            'master_produk_fnb',
                            'master_genre',
                            'master_jabatan',
                            'master_karyawan',
                            'master_kategori_fnb',
                            'master_kursi',
                            'master_metode_pembayaran',
                            'master_pelanggan',
                            'master_promo',
                            'master_studio',
                            'log_stok_fnb',
                            'log_audit_transaksi',
                            'detail_kursi_jadwal',
                            'detail_transaksi_tiket',
                            'detail_transaksi_fnb',
                            'film_genre',
                            'jadwal_tayang',
                            'sesi_kasir',
                            'transaksi',
                        ];

                        $check_tables = mysqli_query($conn, "SHOW TABLES");
                        $tabel_aktual = [];
                        if (mysqli_num_rows($check_tables) > 0) {
                            while ($row = mysqli_fetch_row($check_tables)) {
                                $tabel_aktual[] = $row[0];
                            }
                        }

                        $jumlah_tabel_wajib = count($tabel_wajib); 
                        $jumlah_tabel = 0; 

                        foreach ($tabel_wajib as $tabel) {
                            if (in_array($tabel, $tabel_aktual)) {
                                $jumlah_tabel++;

                                echo "<li class='list-group-item d-flex justify-content-between align-items-center py-1'>
                                <code class='text-dark'>{$tabel}</code> 
                                <span class='badge bg-success-subsub text-success font-monospace' style='font-size:0.75rem;'>Tabel Terdeteksi</span>
                            </li>";
                            } else {
                                echo "<li class='list-group-item d-flex justify-content-between align-items-center py-1 bg-danger-subtle'>
                                <code class='text-danger fw-bold'>{$tabel}</code> 
                                <span class='badge bg-danger text-white font-monospace' style='font-size:0.75rem;'><i class='fa-solid fa-triangle-exclamation me-1'></i> Tabel Tidak Terdeteksi</span>
                            </li>";
                            }
                        }
                    ?>
                </ul>
            </div>
            <div class="mt-3 text-end">
                <span class="badge bg-primary fs-6">Total: <?= $jumlah_tabel; ?> / 20 Tabel Terdeteksi</span>
            </div>
        </div>
    </div>
</div>

<script>
    function jalankanLoading() {
        document.getElementById('loadingOverlay').style.display = 'flex';

        let bar = document.getElementById('progressBar');
        let persentase = 0;

        let interval = setInterval(function() {
            if (persentase >= 90) {
                clearInterval(interval);
            } else {
                let increment = persentase < 50 ? 2 : 1;
                persentase += increment;

                bar.style.width = persentase + '%';
                bar.innerHTML = persentase + '%';
            }
        }, 150);
    }
</script>

<?php include 'template/footer.php'; ?>