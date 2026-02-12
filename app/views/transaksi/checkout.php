<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-sign-out-alt"></i> Check-out Kendaraan</h3>
        <a href="<?= url('transaksi') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <?php if (isset($transaksi)): ?>
            <!-- Display transaksi info -->
            <div class="card" style="background: #f9fafb; padding: 20px; margin-bottom: 20px;">
                <h4>Informasi Parkir</h4>
                <table style="width: 100%;">
                    <tr>
                        <td><strong>Plat Nomor</strong></td>
                        <td>: <?= htmlspecialchars($transaksi['plat_nomor']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kendaraan</strong></td>
                        <td>: <?= ucfirst($transaksi['jenis_kendaraan']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Area Parkir</strong></td>
                        <td>: <?= htmlspecialchars($transaksi['nama_area']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Waktu Masuk</strong></td>
                        <td>: <?= date('d/m/Y H:i', strtotime($transaksi['waktu_masuk'])) ?></td>
                    </tr>
                </table>
            </div>

            <form action="<?= url('transaksi/checkout') ?>" method="POST">
                <input type="hidden" name="id_transaksi" value="<?= $transaksi['id_transaksi'] ?>">
                <div class="form-group">
                    <label for="waktu_keluar"><i class="fas fa-clock"></i> Waktu Keluar</label>
                    <input type="datetime-local" class="form-control" id="waktu_keluar" name="waktu_keluar" 
                           value="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
                
                <div class="flex gap-10">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Proses Check-out
                    </button>
                    <a href="<?= url('transaksi') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        <?php else: ?>
            <!-- Select transaksi aktif -->
            <form action="<?= url('transaksi/checkout') ?>" method="GET">
                <div class="form-group">
                    <label for="id"><i class="fas fa-car"></i> Pilih Kendaraan yang Check-out</label>
                    <select class="form-control" id="id" name="id" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        <?php if (!empty($activeTransaksis)): ?>
                            <?php foreach ($activeTransaksis as $t): ?>
                                <option value="<?= $t['id_transaksi'] ?>">
                                    <?= htmlspecialchars($t['plat_nomor']) ?> - 
                                    Masuk: <?= date('d/m/Y H:i', strtotime($t['waktu_masuk'])) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> Lanjutkan
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
