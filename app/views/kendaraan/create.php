<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-car-side"></i> Tambah Kendaraan Baru</h3>
        <a href="<?= url('kendaraan') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="<?= url('kendaraan/create') ?>" method="POST">
            <div class="form-group">
                <label for="plat_nomor"><i class="fas fa-hashtag"></i> Plat Nomor</label>
                <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" 
                       placeholder="Contoh: B1234XYZ" required style="text-transform: uppercase;">
            </div>
            
            <div class="form-group">
                <label for="jenis_kendaraan"><i class="fas fa-car"></i> Jenis Kendaraan</label>
                <select class="form-control" id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="mobil">Mobil</option>
                    <option value="motor">Motor</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="warna"><i class="fas fa-palette"></i> Warna</label>
                <input type="text" class="form-control" id="warna" name="warna" 
                       placeholder="Contoh: Hitam">
            </div>
            
            <div class="form-group">
                <label for="pemilik"><i class="fas fa-user"></i> Nama Pemilik</label>
                <input type="text" class="form-control" id="pemilik" name="pemilik" 
                       placeholder="Contoh: John Doe">
            </div>
            
            <div class="flex gap-10">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="<?= url('kendaraan') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
