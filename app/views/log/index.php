<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> Log Aktivitas User</h3>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" class="mb-20">
            <div class="flex gap-10">
                <select class="form-control" name="id_user" style="width: 250px;">
                    <option value="">Semua User</option>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id_user'] ?>" 
                                <?= (isset($_GET['id_user']) && $_GET['id_user'] == $u['id_user']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['nama_lengkap']) ?> (<?= $u['role'] ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <input type="date" class="form-control" name="tanggal" style="width: 200px;"
                       value="<?= $_GET['tanggal'] ?? '' ?>" placeholder="Filter tanggal">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <?php if (!empty($_GET['id_user']) || !empty($_GET['tanggal'])): ?>
                    <a href="<?= url('log') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php if (!empty($logs)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($logs as $log): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($log['waktu_aktivitas'])) ?></td>
                            <td><?= htmlspecialchars($log['nama_lengkap']) ?></td>
                            <td>
                                <span class="badge badge-<?= $log['role'] === 'admin' ? 'danger' : ($log['role'] === 'petugas' ? 'warning' : 'primary') ?>">
                                    <?= ucfirst($log['role']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($log['aktivitas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Belum ada log aktivitas.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>