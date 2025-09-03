<?php 
// Memuat header (navbar, <head>, dll)
// Header ini diharapkan sudah me-link ke file CSS Anda
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container mt-4">
    
    <!-- Navigasi Tab Utama -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="keluar-tab" data-bs-toggle="tab" data-bs-target="#surat-keluar" type="button">
                <i class="bi bi-box-arrow-up-right"></i> Registrasi Surat Keluar
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="masuk-tab" data-bs-toggle="tab" data-bs-target="#surat-masuk" type="button">
                <i class="bi bi-box-arrow-in-down-left"></i> Agenda Surat Masuk
            </button>
        </li>
    </ul>

    <!-- Konten untuk Setiap Tab -->
    <div class="tab-content" id="myTabContent">
        
        <!-- ========================================================== -->
        <!-- == TAB KONTEN UNTUK SURAT KELUAR == -->
        <!-- ========================================================== -->
        <div class="tab-pane fade show active" id="surat-keluar" role="tabpanel">
            
            <!-- FORM PEMBUATAN NOMOR -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-light"><strong>Form Pembuatan Nomor Surat Keluar</strong></div>
                <div class="card-body">
                    
                    <!-- Notifikasi Sukses atau Error -->
                    <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type'] ?? 'info' ?> alert-dismissible fade show" role="alert">
                        <?= $_SESSION['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                    <?php endif; ?>

                    <form method="POST" action="/surat/keluar/simpan">
                        <!-- Token Keamanan CSRF -->
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="opd" class="form-label">OPD</label>
                                <select class="form-select" id="opd" name="opd_id" <?php if ($_SESSION['role'] === 'user') echo 'disabled'; ?> required>
                                    <?php if ($_SESSION['role'] !== 'user'): ?>
                                        <option value="">-- Pilih OPD --</option>
                                    <?php endif; ?>
                                    <?php foreach ($opd_list as $opd): ?>
                                        <option value="<?= $opd['id'] ?>" <?php if (isset($user_opd) && $user_opd && $user_opd['id'] == $opd['id']) echo 'selected'; ?>>
                                            <?= htmlspecialchars($opd['nama_opd']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($_SESSION['role'] === 'user'): ?>
                                    <input type="hidden" name="opd_id" value="<?= $_SESSION['opd_id'] ?? '' ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="klasifikasi" class="form-label">Kode Klasifikasi Arsip</label>
                                <select class="form-select" name="klasifikasi_id" id="klasifikasi" required>
                                    <option value="">-- Pilih Kode --</option>
                                    <?php foreach ($klasifikasi_list as $klasifikasi): ?>
                                        <option value="<?= $klasifikasi['id'] ?>">
                                            <?= htmlspecialchars($klasifikasi['kode'] . ' - ' . $klasifikasi['deskripsi']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pemohon" class="form-label">Nama Pemohon</label>
                                <input type="text" class="form-control" name="pemohon" id="pemohon" placeholder="Contoh: Budi Santoso" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tujuan" class="form-label">Tujuan Surat (Kepada)</label>
                                <input type="text" class="form-control" name="tujuan_surat" id="tujuan" placeholder="Contoh: Dinas Pendidikan" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="perihal-keluar" class="form-label">Perihal Surat</label>
                            <textarea class="form-control" name="perihal" id="perihal-keluar" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal-surat" class="form-label">Tanggal Surat</label>
                            <input type="date" class="form-control" name="tanggal_surat" id="tanggal-surat" value="<?= date('Y-m-d') ?>">
                        </div>
                        
                        <!-- === PERBAIKAN DI SINI === -->
                        <?php if (is_superadmin()): ?>
                        <div class="p-3 rounded super-admin-feature">
                            <h5><i class="bi bi-tools"></i> Fitur Khusus Super Administrator</h5>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="isManual" name="is_manual">
                                <label class="form-check-label" for="isManual">Gunakan Nomor Manual (Lompat Nomor)</label>
                            </div>
                            <input type="number" class="form-control mb-3" name="nomor_manual" placeholder="Masukkan nomor urut manual..." disabled>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="isSisipan" name="is_sisipan">
                                <label class="form-check-label" for="isSisipan">Buat Sebagai Nomor Susulan/Sisipan</label>
                            </div>
                            <input type="number" class="form-control" name="nomor_induk" placeholder="Masukkan nomor induk yang akan disisipi..." disabled>
                        </div>
                        <?php endif; ?>
                        <!-- === AKHIR PERBAIKAN === -->
                        
                        <hr>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-gear-fill"></i> Generate Nomor & Simpan</button>
                    </form>
                </div>
            </div>

            <!-- TABEL RIWAYAT SURAT KELUAR -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white"><strong><i class="bi bi-clock-history"></i> Riwayat Surat Keluar</strong></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr><th>Nomor Surat</th><th>Tanggal</th><th>Tujuan</th><th>Perihal</th><th>Pemohon</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayat_keluar)): ?>
                                    <tr><td colspan="5" class="text-center">Belum ada riwayat surat keluar.</td></tr>
                                <?php else: ?>
                                    <?php foreach($riwayat_keluar as $surat): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($surat['nomor_lengkap']) ?></td>
                                        <td><?= htmlspecialchars(date('d M Y', strtotime($surat['tanggal_surat']))) ?></td>
                                        <td><?= htmlspecialchars($surat['tujuan_surat']) ?></td>
                                        <td><?= htmlspecialchars($surat['perihal']) ?></td>
                                        <td><?= htmlspecialchars($surat['pemohon']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================== -->
        <!-- == TAB KONTEN UNTUK SURAT MASUK == -->
        <!-- ========================================================== -->
        <div class="tab-pane fade" id="surat-masuk" role="tabpanel">
            <!-- FORM AGENDA SURAT MASUK -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-light"><strong>Form Agenda Surat Masuk</strong></div>
                <div class="card-body">
                   <form>
                        <div class="mb-3">
                            <label for="nomor-surat-masuk" class="form-label">Nomor Surat Diterima</label>
                            <input type="text" class="form-control" id="nomor-surat-masuk" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal-surat-masuk" class="form-label">Tanggal Surat</label>
                                <input type="date" class="form-control" id="tanggal-surat-masuk" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal-diterima" class="form-label">Tanggal Diterima</label>
                                <input type="date" class="form-control" id="tanggal-diterima" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="asal-surat" class="form-label">Asal/Pengirim Surat</label>
                            <input type="text" class="form-control" id="asal-surat" required>
                        </div>
                        <div class="mb-3">
                            <label for="perihal-masuk" class="form-label">Perihal Surat</label>
                            <textarea class="form-control" id="perihal-masuk" rows="2" required></textarea>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-save-fill"></i> Simpan ke Agenda</button>
                   </form>
                </div>
            </div>

            <!-- TABEL RIWAYAT SURAT MASUK -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white"><strong><i class="bi bi-clock-history"></i> Riwayat Surat Masuk</strong></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr><th>Nomor Surat Diterima</th><th>Tanggal Diterima</th><th>Asal Surat</th><th>Perihal</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayat_masuk)): ?>
                                    <tr><td colspan="4" class="text-center">Belum ada riwayat surat masuk.</td></tr>
                                <?php else: ?>
                                    <?php foreach($riwayat_masuk as $surat): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($surat['nomor_surat_diterima']) ?></td>
                                        <td><?= htmlspecialchars(date('d M Y', strtotime($surat['tanggal_diterima']))) ?></td>
                                        <td><?= htmlspecialchars($surat['asal_surat']) ?></td>
                                        <td><?= htmlspecialchars($surat['perihal']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Memuat footer
// Footer ini diharapkan sudah me-link ke file JS Anda
require_once __DIR__ . '/../layouts/footer.php'; 
?>

