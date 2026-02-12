<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-car-side"></i> Edit Kendaraan</h3>
        <a href="<?= url('kendaraan') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="<?= url('kendaraan/edit/' . $kendaraan['id_kendaraan']) ?>" method="POST">
            <div class="form-group">
                <label for="plat_nomor"><i class="fas fa-hashtag"></i> Plat Nomor</label>
                <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" 
                       value="<?= htmlspecialchars($kendaraan['plat_nomor']) ?>" required style="text-transform: uppercase;">
            </div>
            
            <div class="form-group">
                <label for="jenis_kendaraan"><i class="fas fa-car"></i> Jenis Kendaraan</label>
                <select class="form-control" id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="mobil" <?= $kendaraan['jenis_kendaraan'] === 'mobil' ? 'selected' : '' ?>>Mobil</option>
                    <option value="motor" <?= $kendaraan['jenis_kendaraan'] === 'motor' ? 'selected' : '' ?>>Motor</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="warna"><i class="fas fa-palette"></i> Warna</label>
                <input type="text" class="form-control" id="warna" name="warna" 
                       value="<?= htmlspecialchars($kendaraan['warna'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="pemilik"><i class="fas fa-user"></i> Nama Pemilik</label>
                <input type="text" class="form-control" id="pemilik" name="pemilik" 
                       value="<?= htmlspecialchars($kendaraan['pemilik'] ?? '') ?>">
            </div>
            
            <div class="flex gap-10">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="<?= url('kendaraan') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
