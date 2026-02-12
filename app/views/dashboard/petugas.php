<?php include __DIR__ . '/../layouts/header.php'; ?>

<!-- Dashboard Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon warning">
                <i class="fas fa-car-side"></i>
            </div>
        </div>
        <div class="stat-value"><?= $transaksiAktif ?? 0 ?></div>
        <div class="stat-label">Kendaraan Aktif</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon primary">
                <i class="fas fa-exchange-alt"></i>
            </div>
        </div>
        <div class="stat-value"><?= $transaksiToday ?? 0 ?></div>
        <div class="stat-label">Transaksi Hari Ini</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
    </div>
    <div class="card-body">
        <div class="flex gap-10">
            <a href="<?= url('transaksi/checkin') ?>" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Check-in Kendaraan
           </a>
            <a href="<?= url('transaksi/checkout') ?>" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Check-out Kendaraan
            </a>
        </div>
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

<!-- Active Transactions -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-car"></i> Kendaraan yang Parkir Saat Ini</h3>
    </div>
    <div class="card-body">
        <?php if (!empty($activeTransactions)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Kendaraan</th>
                        <th>Area Parkir</th>
                        <th>Waktu Masuk</th>
                        <th>Durasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeTransactions as $transaksi): ?>
                        <?php
                        $waktuMasuk = new DateTime($transaksi['waktu_masuk']);
                        $sekarang = new DateTime();
                        $durasi = $waktuMasuk->diff($sekarang);
                        $durasiText = $durasi->h . ' jam ' . $durasi->i . ' menit';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($transaksi['no_tiket']) ?></td>
                            <td><?= htmlspecialchars($transaksi['plat_nomor']) ?></td>
                            <td><?= htmlspecialchars($transaksi['jenis_kendaraan']) ?></td>
                            <td><?= htmlspecialchars($transaksi['nama_area']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($transaksi['waktu_masuk'])) ?></td>
                            <td><?= $durasiText ?></td>
                            <td>
                                <a href="<?= url('transaksi/checkout/' . $transaksi['id_transaksi']) ?>" class="btn btn-sm btn-danger">
                                    <i class="fas fa-sign-out-alt"></i> Check-out
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Tidak ada kendaraan yang sedang parkir.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>