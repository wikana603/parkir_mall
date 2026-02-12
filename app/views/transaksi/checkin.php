<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-sign-in-alt"></i> Check-in Kendaraan</h3>
        <a href="<?= url('transaksi') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="<?= url('transaksi/checkin') ?>" method="POST">
            <div class="form-group">
                <label for="id_kendaraan"><i class="fas fa-car"></i> Pilih Kendaraan</label>
                <select class="form-control" id="id_kendaraan" name="id_kendaraan" required>
                    <option value="">-- Pilih Kendaraan --</option>
                    <?php if (!empty($kendaraans)): ?>
                        <?php foreach ($kendaraans as $k): ?>
                            <option value="<?= $k['id_kendaraan'] ?>">
                                <?= htmlspecialchars($k['plat_nomor']) ?> - 
                                <?= ucfirst($k['jenis_kendaraan']) ?> 
                                <?= $k['warna'] ? '(' . htmlspecialchars($k['warna']) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <small>Atau <a href="<?= url('kendaraan/create') ?>">Tambah kendaraan baru</a></small>
            </div>
            
            <div class="form-group">
                <label for="id_area"><i class="fas fa-parking"></i> Pilih Area Parkir</label>
                <select class="form-control" id="id_area" name="id_area" required>
                    <option value="">-- Pilih Area --</option>
                    <?php if (!empty($areas)): ?>
                        <?php foreach ($areas as $area): ?>
                            <?php 
                            $tersedia = $area['kapasitas'] - $area['terisi'];
                            $disabled = $tersedia <= 0 ? 'disabled' : '';
                            ?>
                            <option value="<?= $area['id_area'] ?>" <?= $disabled ?>>
                                <?= htmlspecialchars($area['nama_area']) ?> - 
                                Tersedia: <?= $tersedia ?>/<?= $area['kapasitas'] ?>
                                <?= $disabled ? ' (PENUH)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="waktu_masuk"><i class="fas fa-clock"></i> Waktu Masuk</label>
                <input type="datetime-local" class="form-control" id="waktu_masuk" name="waktu_masuk" 
                       value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>
            
            <div class="flex gap-10">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-sign-in-alt"></i> Check-in
                </button>
                <a href="<?= url('transaksi') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
