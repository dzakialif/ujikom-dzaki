<?php
/**
 * File: hasil.php
 * Fungsi: Menampilkan data pendaftaran beasiswa dari tabel MySQL
 */

require_once 'koneksi.php';

// Mengambil seluruh data pendaftaran (urutan terbaru)
$query = "SELECT * FROM pendaftaran ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error mengambil data: " . mysqli_error($conn));
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <div>
        <h2 class="fw-bold text-dark mb-1">Hasil Pendaftaran</h2>
        <p class="text-muted small mb-0">Daftar pengajuan beasiswa mahasiswa.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">No HP</th>
                        <th class="p-3 text-center">Semester</th>
                        <th class="p-3 text-center">IPK</th>
                        <th class="p-3">Beasiswa</th>
                        <th class="p-3 text-center">Berkas</th>
                        <th class="p-3 text-center">Status Ajuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) > 0): 
                        for($no = 1; $row = mysqli_fetch_assoc($result); $no++): 
                    ?>
                    <tr>
                        <td class="p-3 align-middle"><?= $no ?></td>
                        <td class="p-3 align-middle fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                        <td class="p-3 align-middle"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="p-3 align-middle"><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td class="p-3 text-center align-middle"><?= $row['semester'] ?></td>
                        <td class="p-3 text-center align-middle fw-bold <?= ($row['ipk'] >= 3) ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($row['ipk'], 2) ?>
                        </td>
                        <td class="p-3 align-middle">
                            <span class="badge bg-info text-dark"><?= htmlspecialchars($row['pilihan_beasiswa']) ?></span>
                        </td>
                        <td class="p-3 text-center align-middle">
                            <?php if(!empty($row['berkas'])): ?>
                                <a href="uploads/<?= $row['berkas'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 text-center align-middle">
                            <!-- Label Status Ajuan: Sesuai Instruksi Ujikom -->
                            <span class="badge bg-warning text-dark px-3 py-2">
                                <?= htmlspecialchars($row['status_ajuan']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        endfor; 
                    else:
                    ?>
                    <tr>
                        <td colspan="9" class="text-center p-5 text-muted">
                            Belum ada pendaftaran.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
