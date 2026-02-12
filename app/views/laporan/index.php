<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-chart-bar"></i> Laporan Pendapatan</h3>
        <a href="<?= url('lap oran/export') ?>" class="btn btn-success">
            <i class="fas fa-download"></i> Export Excel
        </a>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" class="mb-20">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                <div class="form-group">
                    <label for="tanggal_dari">Dari Tanggal</label>
                    <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari" 
                           value="<?= $_GET['tanggal_dari'] ?? date('Y-m-01') ?>">
                </div>
                <div class="form-group">
                    <label for="tanggal_sampai">Sampai Tanggal</label>
                    <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai" 
                           value="<?= $_GET['tanggal_sampai'] ?? date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label for="jenis">Jenis Kendaraan</label>
                    <select class="form-control" id="jenis" name="jenis">
                        <option value="">Semua</option>
                        <option value="mobil" <?= (isset($_GET['jenis']) && $_GET['jenis'] === 'mobil') ? 'selected' : '' ?>>Mobil</option>
                        <option value="motor" <?= (isset($_GET['jenis']) && $_GET['jenis'] === 'motor') ? 'selected' : '' ?>>Motor</option>
                    </select>
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- Summary Cards -->
        <div class="stats-grid mb-20">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-icon success">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <div class="stat-value">Rp <?= number_format($totalPendapatan ?? 0, 0, ',', '.') ?></div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-icon primary">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                </div>
                <div class="stat-value"><?= $totalTransaksi ?? 0 ?></div>
                <div class="stat-label">Total Transaksi</div>
            </div>
        </div>

        <!-- Detail Table -->
        <?php if (!empty($laporans)): ?>
            <h4 class="mt-20 mb-20">Detail Transaksi</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Durasi (jam)</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($laporans as $lap): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($lap['waktu_keluar'])) ?></td>
                            <td><?= htmlspecialchars($lap['plat_nomor']) ?></td>
                            <td>
                                <span class="badge badge-<?= $lap['jenis_kendaraan'] === 'mobil' ? 'primary' : 'warning' ?>">
                                    <?= ucfirst($lap['jenis_kendaraan']) ?>
                                </span>
                            </td>
                            <td><?= number_format($lap['durasi_jam'], 2) ?></td>
                            <td>Rp <?= number_format($lap['biaya_total'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight: bold; background: #f9fafb;">
                        <td colspan="5" style="text-align: right;">TOTAL:</td>
                        <td>Rp <?= number_format($totalPendapatan ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Tidak ada data untuk periode ini.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>