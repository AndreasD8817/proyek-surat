<?php 
// Memuat header (navbar, <head>, dll)
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container mt-4">
    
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

    <div class="tab-content" id="myTabContent">
        
        <div class="tab-pane fade show active" id="surat-keluar" role="tabpanel">
            
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-light"><strong>Form Pembuatan Nomor Surat Keluar</strong></div>
                <div class="card-body">
                    
                    <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type'] ?? 'info' ?> alert-dismissible fade show" role="alert">
                        <?= $_SESSION['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                    <?php endif; ?>

                    <form method="POST" action="/surat/keluar/simpan">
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
                        
                        <hr>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-gear-fill"></i> Generate Nomor & Simpan</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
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

        <div class="tab-pane fade" id="surat-masuk" role="tabpanel">
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-light"><strong>Form Agenda Surat Masuk</strong></div>
                <div class="card-body">
                   <form method="POST" action="/surat/masuk/simpan">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        
                        <?php if ($_SESSION['role'] !== 'user'): ?>
                        <div class="mb-3">
                            <label for="opd-penerima" class="form-label">OPD Penerima</label>
                            <select class="form-select" id="opd-penerima" name="opd_penerima_id" required>
                                <option value="">-- Pilih OPD Penerima --</option>
                                <?php foreach ($opd_list as $opd): ?>
                                    <option value="<?= $opd['id'] ?>">
                                        <?= htmlspecialchars($opd['nama_opd']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="nomor-surat-masuk" class="form-label">Nomor Surat Diterima</label>
                            <input type="text" class="form-control" id="nomor-surat-masuk" name="nomor_surat_diterima" placeholder="Contoh: 123/ABC/2025" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal-surat-masuk" class="form-label">Tanggal Surat</label>
                                <input type="date" class="form-control" id="tanggal-surat-masuk" name="tanggal_surat" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggal-diterima" class="form-label">Tanggal Diterima</label>
                                <input type="date" class="form-control" id="tanggal-diterima" name="tanggal_diterima" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="asal-surat" class="form-label">Asal/Pengirim Surat</label>
                            <input type="text" class="form-control" id="asal-surat" name="asal_surat" placeholder="Contoh: Kementerian Dalam Negeri" required>
                        </div>
                        <div class="mb-3">
                            <label for="perihal-masuk" class="form-label">Perihal Surat</label>
                            <textarea class="form-control" id="perihal-masuk" name="perihal" rows="2" required></textarea>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-save-fill"></i> Simpan ke Agenda</button>
                   </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-success text-white"><strong><i class="bi bi-clock-history"></i> Riwayat Surat Masuk</strong></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nomor Surat Diterima</th>
                                    <th>Tanggal Diterima</th>
                                    <th>Asal Surat</th>
                                    <th>Perihal</th>
                                    <?php if ($_SESSION['role'] !== 'user'): ?>
                                    <th>OPD Penerima</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($riwayat_masuk)): ?>
                                    <td colspan="<?= ($_SESSION['role'] !== 'user') ? '5' : '4' ?>" class="text-center">Belum ada riwayat surat masuk.</td>
                                <?php else: ?>
                                    <?php foreach($riwayat_masuk as $surat): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($surat['nomor_surat_diterima']) ?></td>
                                        <td><?= htmlspecialchars(date('d M Y', strtotime($surat['tanggal_diterima']))) ?></td>
                                        <td><?= htmlspecialchars($surat['asal_surat']) ?></td>
                                        <td><?= htmlspecialchars($surat['perihal']) ?></td>
                                        <?php if ($_SESSION['role'] !== 'user'): ?>
                                        <td><?= htmlspecialchars($surat['nama_opd']) ?></td>
                                        <?php endif; ?>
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

<script>
// Skrip sederhana untuk menjaga tab aktif setelah halaman di-refresh
document.addEventListener("DOMContentLoaded", function() {
    if (location.hash) {
        const tabTrigger = document.querySelector('button[data-bs-target="' + location.hash + '"]');
        if (tabTrigger) {
            new bootstrap.Tab(tabTrigger).show();
        }
    }

    const triggerTabList = [].slice.call(document.querySelectorAll('#myTab button'));
    triggerTabList.forEach(function(triggerEl) {
        const tabPane = document.querySelector(triggerEl.dataset.bsTarget);
        if (!tabPane) return;
        
        triggerEl.addEventListener('shown.bs.tab', function(event) {
            window.history.replaceState({}, document.title, window.location.pathname + event.target.dataset.bsTarget);
        });
    });
});
</script>

<?php 
// Memuat footer
require_once __DIR__ . '/../layouts/footer.php'; 
?>