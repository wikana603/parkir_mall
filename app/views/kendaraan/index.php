<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-car"></i> Kelola Kendaraan</h3>
        <a href="<?= url('kendaraan/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kendaraan
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($kendaraan)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Warna</th>
                        <th>Pemilik</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($kendaraan as $kendaraan): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($kendaraan['plat_nomor']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $kendaraan['jenis_kendaraan'] === 'mobil' ? 'primary' : 'warning' ?>">
                                    <i class="fas fa-<?= $kendaraan['jenis_kendaraan'] === 'mobil' ? 'car' : 'motorcycle' ?>"></i>
                                    <?= ucfirst($kendaraan['jenis_kendaraan']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($kendaraan['warna'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($kendaraan['pemilik'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($kendaraan['created_at'])) ?></td>
                            <td>
                                <a href="<?= url('kendaraan/edit/' . $kendaraan['id_kendaraan']) ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="<?= url('kendaraan/delete/' . $kendaraan['id_kendaraan']) ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Belum ada data kendaraan.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
