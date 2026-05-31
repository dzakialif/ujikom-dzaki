<?php
/**
 * File: daftar.php
 * Fungsi: Menampilkan form pendaftaran dan memproses data POST (Insert ke MySQL).
 */

require_once 'koneksi.php';

// Simulasi nilai IPK otomatis (konstanta ujikom)
$ipk_mahasiswa = 4.1;
$is_eligible = ($ipk_mahasiswa >= 3.0 && $ipk_mahasiswa <= 4.0);

$pesan = "";
$tipe_pesan = "";

// Jika tombol "Daftar" ditekan
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $semester = (int) $_POST['semester'];
    $pilihan_beasiswa = mysqli_real_escape_string($conn, $_POST['pilihan_beasiswa']);
    
    // Proses Upload Berkas
    $berkas = "";
    if (isset($_FILES['berkas']) && $_FILES['berkas']['error'] == 0) {
        $file_name = $_FILES['berkas']['name'];
        $file_tmp = $_FILES['berkas']['tmp_name'];
        $file_size = $_FILES['berkas']['size'];
        
        // Ambil ekstensi
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'zip'];
        
        if (!in_array($ext, $allowed)) {
            $pesan = "Format file tidak diizinkan! Gunakan PDF, JPG, atau ZIP.";
            $tipe_pesan = "danger";
        } elseif ($file_size > 5000000) { // 5MB limit
            $pesan = "Ukuran file terlalu besar (Maks 5MB).";
            $tipe_pesan = "danger";
        } else {
            // Buat nama file unik
            $berkas = time() . "_" . $file_name;
            $upload_path = 'uploads/' . $berkas;
            
            // Pindahkan file ke folder uploads/
            if (!move_uploaded_file($file_tmp, $upload_path)) {
                $pesan = "Gagal mengupload file.";
                $tipe_pesan = "danger";
                $berkas = ""; // Reset nama berkas jika gagal
            }
        }
    }

    // Jika tidak ada error (pesan kosong), simpan ke database
    if (empty($pesan)) {
        // Status Ajuan otomatis 'belum di verifikasi' (default dari schema)
        $query = "INSERT INTO pendaftaran (nama, email, no_hp, semester, ipk, pilihan_beasiswa, berkas) 
                  VALUES ('$nama', '$email', '$no_hp', $semester, $ipk_mahasiswa, '$pilihan_beasiswa', '$berkas')";
        
        if (mysqli_query($conn, $query)) {
            $pesan = "Pendaftaran berhasil disimpan!";
            $tipe_pesan = "success";
        } else {
            $pesan = "Terjadi kesalahan: " . mysqli_error($conn);
            $tipe_pesan = "danger";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="mb-4 text-center">
            <h2 class="fw-bold">Form Pendaftaran</h2>
            <p class="text-muted">Isi data dengan lengkap dan benar.</p>
        </div>

        <?php if ($pesan): ?>
            <div class="alert alert-<?= $tipe_pesan ?> shadow-sm">
                <?= $pesan ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                
                <form action="index.php?page=daftar" method="POST" enctype="multipart/form-data">
                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama">
                    </div>
                    
                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="email@contoh.com">
                    </div>
                    
                    <!-- No HP (hanya angka) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="number" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                    </div>
                    
                    <!-- Semester -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php for($i=1; $i<=8; $i++): ?>
                                <option value="<?= $i ?>">Semester <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- IPK (Readonly) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">IPK Terakhir (Otomatis)</label>
                        <input type="text" class="form-control fw-bold text-primary bg-light" value="<?= number_format($ipk_mahasiswa, 2) ?>" readonly>
                        <?php if($ipk_mahasiswa < 3): ?>
                            <small class="text-danger">⚠️ IPK Anda di bawah 3.00, tidak memenuhi syarat untuk mendaftar.</small>
                        <?php elseif($ipk_mahasiswa > 4): ?>
                            <small class="text-danger">⚠️ IPK melebihi batas, tidak memenuhi syarat untuk mendaftar.</small>
                        <?php endif; ?>
                    </div>

                    <!-- Pilihan Beasiswa -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilihan Beasiswa</label>
                        <select name="pilihan_beasiswa" class="form-select" <?= !$is_eligible ? 'disabled' : 'required' ?> id="pilihan_beasiswa">
                            <option value="">-- Pilih Beasiswa --</option>
                            <option value="Beasiswa Akademik">Beasiswa Akademik</option>
                            <option value="Beasiswa Non-Akademik">Beasiswa Non-Akademik</option>
                        </select>
                    </div>

                    <!-- Upload Berkas -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload Berkas (PDF/JPG/ZIP)</label>
                        <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.zip" <?= !$is_eligible ? 'disabled' : 'required' ?>>
                    </div>

                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" name="submit" class="btn btn-primary px-4" <?= !$is_eligible ? 'disabled' : '' ?>>
                            📝 Daftar
                        </button>
                        <a href="index.php?page=daftar" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </form>

            </div>
        </div>
        
    </div>
</div>

<script>
    // Fitur mengaktifkan/menonaktifkan elemen form berdasarkan IPK (Javascript)
    document.addEventListener("DOMContentLoaded", function() {
        const isEligible = <?= $is_eligible ? 'true' : 'false' ?>;
        
        const selectBeasiswa = document.getElementById('pilihan_beasiswa');
        const inputBerkas = document.querySelector('input[name="berkas"]');
        const btnSubmit = document.querySelector('button[name="submit"]');

        if (isEligible) {
            // Jika eligible, aktifkan (enabled)
            if(selectBeasiswa) selectBeasiswa.disabled = false;
            if(inputBerkas) inputBerkas.disabled = false;
            if(btnSubmit) btnSubmit.disabled = false;
        } else {
            // Jika tidak eligible, nonaktifkan (disabled)
            if(selectBeasiswa) selectBeasiswa.disabled = true;
            if(inputBerkas) inputBerkas.disabled = true;
            if(btnSubmit) btnSubmit.disabled = true;
        }
    });
</script>
