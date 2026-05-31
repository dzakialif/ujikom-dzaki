<?php
/**
 * File: pilihan.php
 * Fungsi: Menampilkan daftar pilihan jenis beasiswa dan syaratnya.
 */
?>
<div class="mb-4 border-bottom pb-2">
    <h2 class="fw-bold text-dark">Pilihan Beasiswa</h2>
    <p class="text-muted">Pahami syarat dan ketentuan sebelum mendaftar.</p>
</div>

<div class="row g-4">
    <!-- Beasiswa Akademik -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="card-title text-primary fw-bold mb-3">Beasiswa Akademik</h4>
                <p class="card-text text-muted mb-4">Beasiswa bagi mahasiswa dengan prestasi akademik cemerlang (IPK tinggi).</p>
                
                <h6 class="fw-bold">Persyaratan:</h6>
                <ul class="text-muted small">
                    <li>IPK Minimal 3.00</li>
                    <li>Mahasiswa aktif semester 2 - 8</li>
                    <li>Tidak sedang menerima beasiswa lain</li>
                    <li>Surat rekomendasi dari dosen pembimbing</li>
                </ul>
                <hr>
                <div class="d-flex justify-content-between small">
                    <span class="badge bg-primary text-white p-2">Kuota: 50 Orang</span>
                    <span class="badge bg-secondary p-2">Batas: 30 Juni 2026</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Beasiswa Non-Akademik -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="card-title text-success fw-bold mb-3">Beasiswa Non-Akademik</h4>
                <p class="card-text text-muted mb-4">Beasiswa bagi mahasiswa berprestasi di bidang olahraga, seni, atau organisasi.</p>
                
                <h6 class="fw-bold">Persyaratan:</h6>
                <ul class="text-muted small">
                    <li>IPK Minimal 3.00</li>
                    <li>Memiliki piagam/sertifikat kejuaraan/prestasi</li>
                    <li>Mahasiswa aktif semester 2 - 8</li>
                    <li>Keterangan aktif organisasi kemahasiswaan</li>
                </ul>
                <hr>
                <div class="d-flex justify-content-between small">
                    <span class="badge bg-success text-white p-2">Kuota: 30 Orang</span>
                    <span class="badge bg-secondary p-2">Batas: 30 Juni 2026</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info mt-5 shadow-sm border-0">
    <strong>💡 Penting:</strong> Sistem akan secara otomatis memverifikasi nilai IPK Anda saat melakukan pendaftaran. Jika IPK di bawah 3.00, tombol daftar akan dinonaktifkan.
</div>
