<?php
include 'config/conn.php';
include 'template/header.php';

$pesan = "";

// ==========================================
// 1. INSERT QUERY (ADD Film & Genre)
// ==========================================
if (isset($_POST['submit_tambah'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $durasi = $_POST['durasi'];
    $rating = $_POST['rating'];

    mysqli_begin_transaction($conn);
    try {
        $q_insert = mysqli_query($conn, "INSERT INTO master_film (judul_film, durasi, rating_usia) VALUES ('$judul', $durasi, '$rating')");
        if (!$q_insert) throw new Exception(mysqli_error($conn));

        $id_film_baru = mysqli_insert_id($conn);

        if (isset($_POST['genres']) && is_array($_POST['genres'])) {
            foreach ($_POST['genres'] as $id_genre) {
                mysqli_query($conn, "INSERT INTO film_genre (id_film, id_genre) VALUES ($id_film_baru, $id_genre)");
            }
        }

        if (isset($_POST['is_active'])) {
            $jam_mulai = $_POST['jam_mulai'];
            $harga_tiket = $_POST['harga_tiket'];

            // Default: CURDATE(), Jam Selesai 23:59:00, id_studio = 1
            $q_jadwal = "INSERT INTO jadwal_tayang (tanggal_tayang, jam_mulai, jam_selesai, harga_tiket, id_film, id_studio) 
                 VALUES (CURDATE(), '$jam_mulai', '23:59:00', $harga_tiket, $id_film_baru, 1)";
            if (!mysqli_query($conn, $q_jadwal)) throw new Exception(mysqli_error($conn));
        }

        mysqli_commit($conn);
        $pesan = "<div class='alert alert-success border-0 shadow-sm'><i class='fa-solid fa-check me-2'></i>The new film and its genre have been successfully added!</div>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $pesan = "<div class='alert alert-danger'>Failed to add new film: " . $e->getMessage() . "</div>";
    }
}

// ==========================================
// 2. UPDATE QUERY (Edit Film & Genre)
// ==========================================
if (isset($_POST['submit_edit'])) {
    $id_edit = $_POST['id_film'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $durasi = $_POST['durasi'];
    $rating = $_POST['rating'];

    mysqli_begin_transaction($conn);
    try {
        $q_update = mysqli_query($conn, "UPDATE master_film SET judul_film='$judul', durasi=$durasi, rating_usia='$rating' WHERE id_film = $id_edit");
        if (!$q_update) throw new Exception(mysqli_error($conn));

        mysqli_query($conn, "DELETE FROM film_genre WHERE id_film = $id_edit");
        if (isset($_POST['genres']) && is_array($_POST['genres'])) {
            foreach ($_POST['genres'] as $id_genre) {
                mysqli_query($conn, "INSERT INTO film_genre (id_film, id_genre) VALUES ($id_edit, $id_genre)");
            }
        }

        if (isset($_POST['is_active'])) {
            $jam_mulai = $_POST['jam_mulai'];
            $harga_tiket = $_POST['harga_tiket'];

            // Cek apakah jadwal hari ini sudah ada
            $cek_jadwal = mysqli_query($conn, "SELECT id_jadwal FROM jadwal_tayang WHERE id_film = $id_edit AND tanggal_tayang = CURDATE()");
            if (mysqli_num_rows($cek_jadwal) > 0) {
                $q_upd_jadwal = "UPDATE jadwal_tayang SET jam_mulai='$jam_mulai', harga_tiket=$harga_tiket WHERE id_film=$id_edit AND tanggal_tayang=CURDATE()";
                if (!mysqli_query($conn, $q_upd_jadwal)) throw new Exception(mysqli_error($conn));
            } else {
                $q_ins_jadwal = "INSERT INTO jadwal_tayang (tanggal_tayang, jam_mulai, jam_selesai, harga_tiket, id_film, id_studio) 
                         VALUES (CURDATE(), '$jam_mulai', '23:59:00', $harga_tiket, $id_edit, 1)";
                if (!mysqli_query($conn, $q_ins_jadwal)) throw new Exception(mysqli_error($conn));
            }
        } else {
            mysqli_query($conn, "DELETE FROM jadwal_tayang WHERE id_film = $id_edit");
        }

        mysqli_commit($conn);
        $pesan = "<div class='alert alert-info border-0 shadow-sm'><i class='fa-solid fa-pen-to-square me-2'></i>Film and genre data has been successfully updated!</div>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $pesan = "<div class='alert alert-danger'>Failed to update film: " . $e->getMessage() . "</div>";
    }
}

// ==========================================
// 3. DELETE QUERY (Delete Data)
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_delete = mysqli_query($conn, "DELETE FROM master_film WHERE id_film = $id_hapus");

    if ($query_delete) {
        $pesan = "<div class='alert alert-warning border-0 shadow-sm'><i class='fa-solid fa-trash me-2'></i>Film data has been successfully deleted!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Failed to delete film: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="card-custom p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-database me-2 text-primary"></i> Data Master Film</h5>
        </div>
        <button class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="fa-solid fa-plus me-2"></i> Tambah Film</button>
    </div>

    <?= $pesan; ?>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="3%" class="text-center">ID</th>
                    <th width="22%">Film Title</th>
                    <th width="25%">Genre Category</th>
                    <th width="8%" class="text-center">Duration & Rating</th>
                    <th width="8%" class="text-center">Jam Tayang</th>
                    <th width="9%" class="text-center">Harga Tiket</th>
                    <th width="8%" class="text-center">Status</th>
                    <th width="15%" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // ==========================================
                // 4. SELECT QUERY (Display Film Data with Genre)
                // ==========================================
                $q_select = "
                    SELECT 
                        f.id_film, 
                        f.judul_film, 
                        f.durasi, 
                        f.rating_usia, 
                        GROUP_CONCAT(g.nama_genre SEPARATOR ', ') AS genre_list,
                        j.id_jadwal,
                        j.jam_mulai,
                        j.harga_tiket
                    FROM master_film f
                    LEFT JOIN film_genre fg ON f.id_film = fg.id_film
                    LEFT JOIN master_genre g ON fg.id_genre = g.id_genre
                    LEFT JOIN jadwal_tayang j ON f.id_film = j.id_film
                    GROUP BY f.id_film
                    ORDER BY f.id_film DESC
                ";
                $query_film = mysqli_query($conn, $q_select);

                $modals_html = "";

                if (mysqli_num_rows($query_film) > 0) {
                    while ($row = mysqli_fetch_assoc($query_film)) {
                        $genre_tampil = $row['genre_list'] != '' ? $row['genre_list'] : '<i class="text-muted small">Tanpa Genre</i>';

                        echo "<tr>";
                        echo "<td class='text-center'>" . $row['id_film'] . "</td>";
                        echo "<td class='fw-bold'>" . $row['judul_film'] . "</td>";
                        echo "<td><i class='fa-solid fa-tags text-muted me-2 small'></i>" . $genre_tampil . "</td>";
                        echo "<td class='text-center'>
                                <span class='d-block mb-1'>" . $row['durasi'] . " Menit</span>
                                <span class='badge bg-warning text-dark'>" . $row['rating_usia'] . "</span>
                              </td>";
                        $jam_mulai = $row['jam_mulai'] ? "<span>" . $row['jam_mulai'] . "</span>" : "<span>N/A</span>";
                        echo "<td class='text-center'>" . $jam_mulai . "</td>";
                        $harga_tiket = $row['harga_tiket'] ? "<span>Rp" . number_format($row['harga_tiket'], 0, ',', '.') . "</span>" : "<span>N/A</span>";
                        echo "<td class='text-center'>" . $harga_tiket . "</td>";
                        $status_badge = $row['id_jadwal'] ? "<span class='badge bg-success'>Aktif</span>" : "<span class='badge bg-secondary'>Tidak Aktif</span>";
                        echo "<td class='text-center'>{$status_badge}</td>";
                        echo "<td class='text-center'>
                                <button class='btn btn-sm btn-outline-info me-1' data-bs-toggle='modal' data-bs-target='#modalEdit" . $row['id_film'] . "'><i class='fa-solid fa-pen'></i> Edit</button>
                                <a href='?hapus=" . $row['id_film'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this film?\")'><i class='fa-solid fa-trash'></i></a>
                              </td>";
                        echo "</tr>";

                        ob_start();
                ?>
                        <div class="modal fade" id="modalEdit<?= $row['id_film'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-info text-dark">
                                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Film Data</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="" method="POST">
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="id_film" value="<?= $row['id_film'] ?>">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Film Title</label>
                                                <input type="text" name="judul" class="form-control" value="<?= $row['judul_film'] ?>" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Duration (Min)</label>
                                                    <input type="number" name="durasi" class="form-control" value="<?= $row['durasi'] ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">Rating</label>
                                                    <select name="rating" class="form-select" required>
                                                        <option value="SU" <?= $row['rating_usia'] == 'SU' ? 'selected' : '' ?>>SU</option>
                                                        <option value="R13" <?= $row['rating_usia'] == 'R13' ? 'selected' : '' ?>>R13</option>
                                                        <option value="D17" <?= $row['rating_usia'] == 'D17' ? 'selected' : '' ?>>D17</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold d-block">Genre (Check 1 or more)</label>
                                                <div class="row px-2">
                                                    <?php
                                                    $q_all_genre = mysqli_query($conn, "SELECT * FROM master_genre");
                                                    $arr_genre_film = explode(', ', $row['genre_list'] ?? '');
                                                    while ($g = mysqli_fetch_assoc($q_all_genre)) {
                                                        $checked = in_array($g['nama_genre'], $arr_genre_film) ? 'checked' : '';
                                                        echo "<div class='col-6 form-check mb-1'>
                                                          <input class='form-check-input' type='checkbox' name='genres[]' value='{$g['id_genre']}' id='g_edit_{$row['id_film']}_{$g['id_genre']}' $checked>
                                                          <label class='form-check-label' for='g_edit_{$row['id_film']}_{$g['id_genre']}'>{$g['nama_genre']}</label>
                                                        </div>";
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                            $is_checked = $row['id_jadwal'] ? 'checked' : '';
                                            $display_style = $row['id_jadwal'] ? 'block' : 'none';
                                            ?>
                                            <div class="mb-3 border p-3 rounded bg-light">
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="cek_aktif_edit_<?= $row['id_film'] ?>" <?= $is_checked ?> onchange="toggleJadwal('edit', <?= $row['id_film'] ?>)">
                                                    <label class="form-check-label fw-bold" for="cek_aktif_edit_<?= $row['id_film'] ?>">Status Aktif Film</label>
                                                </div>
                                                <div id="form_jadwal_edit_<?= $row['id_film'] ?>" style="display: <?= $display_style ?>;">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Jam Tayang Mulai</label>
                                                            <input type="time" name="jam_mulai" id="jam_mulai_edit_<?= $row['id_film'] ?>" class="form-control" value="<?= $row['jam_mulai'] ?? '' ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Harga Tiket (Rp)</label>
                                                            <input type="number" name="harga_tiket" id="harga_tiket_edit_<?= $row['id_film'] ?>" class="form-control" value="<?= $row['harga_tiket'] ?? '' ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="submit_edit" class="btn btn-info fw-bold text-dark">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                <?php
                        $modals_html .= ob_get_clean();
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center text-muted py-4'>Data film kosong.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?= $modals_html; ?>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-film me-2"></i> Add New Film</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Film Title</label>
                        <input type="text" name="judul" class="form-control" placeholder="Enter film title..." required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Duration (Min)</label>
                            <input type="number" name="durasi" class="form-control" placeholder="120" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="SU">SU (Semua Umur)</option>
                                <option value="R13">R13 (Remaja)</option>
                                <option value="D17">D17 (Dewasa)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold d-block">Genre (Check 1 or more)</label>
                        <div class="row px-2">
                            <?php
                            $q_all_genre_tambah = mysqli_query($conn, "SELECT * FROM master_genre");
                            while ($g = mysqli_fetch_assoc($q_all_genre_tambah)) {
                                echo "<div class='col-6 form-check mb-1'>
                                  <input class='form-check-input' type='checkbox' name='genres[]' value='{$g['id_genre']}' id='g_tambah_{$g['id_genre']}'>
                                  <label class='form-check-label' for='g_tambah_{$g['id_genre']}'>{$g['nama_genre']}</label>
                                </div>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="mb-3 border p-3 rounded bg-light">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="cek_aktif_tambah" onchange="toggleJadwal('tambah', null)">
                            <label class="form-check-label fw-bold" for="cek_aktif_tambah">Aktifkan Film (Reservasi Tersedia)</label>
                        </div>
                        <div id="form_jadwal_tambah" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Jam Tayang Mulai</label>
                                    <input type="time" name="jam_mulai" id="jam_mulai_tambah" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Harga Tiket (Rp)</label>
                                    <input type="number" name="harga_tiket" id="harga_tiket_tambah" class="form-control" placeholder="Contoh: 50000">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_tambah" class="btn btn-primary fw-bold">Save Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleJadwal(tipe, idFilm) {
        let isChecked, container, inputJam, inputHarga;

        if (tipe === 'tambah') {
            isChecked = document.getElementById('cek_aktif_tambah').checked;
            container = document.getElementById('form_jadwal_tambah');
            inputJam = document.getElementById('jam_mulai_tambah');
            inputHarga = document.getElementById('harga_tiket_tambah');
        } else {
            isChecked = document.getElementById('cek_aktif_edit_' + idFilm).checked;
            container = document.getElementById('form_jadwal_edit_' + idFilm);
            inputJam = document.getElementById('jam_mulai_edit_' + idFilm);
            inputHarga = document.getElementById('harga_tiket_edit_' + idFilm);
        }

        if (isChecked) {
            container.style.display = 'block';
            inputJam.setAttribute('required', 'true');
            inputHarga.setAttribute('required', 'true');
        } else {
            container.style.display = 'none';
            inputJam.removeAttribute('required');
            inputHarga.removeAttribute('required');
        }
    }
</script>

<?php include 'template/footer.php'; ?>