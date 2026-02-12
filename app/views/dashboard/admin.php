<?php include __DIR__ . '/../layouts/header.php'; ?>

<!-- Dashboard Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon primary">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="stat-value"><?= $totalUsers ?? 0 ?></div>
        <div class="stat-label">Total User</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon success">
                <i class="fas fa-car"></i>
            </div>
        </div>
        <div class="stat-value"><?= $totalKendaraan ?? 0 ?></div>
        <div class="stat-label">Total Kendaraan</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon warning">
                <i class="fas fa-exchange-alt"></i>
            </div>
        </div>
        <div class="stat-value"><?= $totalTransaksiToday ?? 0 ?></div>
        <div class="stat-label">Transaksi Hari Ini</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon danger">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-value">Rp <?= number_format($revenueToday ?? 0, 0, ',', '.') ?></div>
        <div class="stat-label">Pendapatan Hari Ini</div>
    </div>
</div>

<!-- Area Parkir Status -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-parking"></i> Status Area Parkir</h3>
    </div>
    <div class="card-body">
        <?php if (!empty($areaParkir)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Terisi</th>
                        <th>Tersedia</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($areaParkir as $area): ?>
                        <?php 
                        $tersedia = $area['kapasitas'] - $area['terisi'];
                        $persentase = ($area['terisi'] / $area['kapasitas']) * 100;
                        if ($persentase >= 80) {
                            $badgeClass = 'danger';
                            $statusText = 'Hampir Penuh';
                        } elseif ($persentase >= 50) {
                            $badgeClass = 'warning';
                            $statusText = 'Sedang';
                        } else {
                            $badgeClass = 'success';
                            $statusText = 'Tersedia';
                        }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($area['nama_area']) ?></td>
                            <td><?= $area['kapasitas'] ?></td>
                            <td><?= $area['terisi'] ?></td>
                            <td><?= $tersedia ?></td>
                            <td>
                                <span class="badge badge-<?= $badgeClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Belum ada data area parkir.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> Transaksi Terakhir</h3>
        <a href="<?= url('transaksi') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php if (!empty($recentTransactions)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Plat Nomor</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTransactions as $transaksi): ?>
                        <tr>
                            <td><?= htmlspecialchars($transaksi['no_tiket']) ?></td>
                            <td><?= htmlspecialchars($transaksi['plat_nomor']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($transaksi['waktu_masuk'])) ?></td>
                            <td><?= $transaksi['waktu_keluar'] ? date('d/m/Y H:i', strtotime($transaksi['waktu_keluar'])) : '-' ?></td>
                            <td>Rp <?= number_format($transaksi['total_bayar'] ?? 0, 0, ',', '.') ?></td>
                            <td>
                                <span class="badge badge-<?= $transaksi['status'] === 'selesai' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($transaksi['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Belum ada transaksi.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>