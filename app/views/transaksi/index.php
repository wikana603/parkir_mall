<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-exchange-alt"></i> Daftar Transaksi Parkir</h3>
        <div class="flex gap-10">
            <a href="<?= url('transaksi/checkin') ?>" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Check-in
            </a>
            <a href="<?= url('transaksi/checkout') ?>" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Check-out
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <div class="mb-20">
            <form method="GET" class="flex gap-10">
                <select name="status" class="form-control" style="width: 200px;">
                    <option value="">Semua Status</option>
                    <option value="masuk" <?= (isset($_GET['status']) && $_GET['status'] === 'masuk') ? 'selected' : '' ?>>Masuk</option>
                    <option value="keluar" <?= (isset($_GET['status']) && $_GET['status'] === 'keluar') ? 'selected' : '' ?>>Keluar</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>
        </div>

        <?php if (!empty($transaksis)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Area Parkir</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($transaksis as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($t['plat_nomor']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $t['jenis_kendaraan'] === 'mobil' ? 'primary' : 'warning' ?>">
                                    <?= ucfirst($t['jenis_kendaraan']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($t['nama_area']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($t['waktu_masuk'])) ?></td>
                            <td><?= $t['waktu_keluar'] ? date('d/m/Y H:i', strtotime($t['waktu_keluar'])) : '-' ?></td>
                            <td><?= $t['durasi_jam'] ? number_format($t['durasi_jam'], 2) . ' jam' : '-' ?></td>
                            <td><?= $t['biaya_total'] ? 'Rp ' . number_format($t['biaya_total'], 0, ',', '.') : '-' ?></td>
                            <td>
                                <span class="badge badge-<?= $t['status'] === 'keluar' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($t['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($t['status'] === 'masuk'): ?>
                                    <a href="<?= url('transaksi/checkout/' . $t['id_transaksi']) ?>" class="btn btn-sm btn-danger">
                                        <i class="fas fa-sign-out-alt"></i> Check-out
                                    </a>
                                <?php else: ?>
                                    <a href="<?= url('transaksi/struk/' . $t['id_transaksi']) ?>" class="btn btn-sm btn-info" target="_blank">
                                        <i class="fas fa-receipt"></i> Struk
                                    </a>
                                <?php endif; ?>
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