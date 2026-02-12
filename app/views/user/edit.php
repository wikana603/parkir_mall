<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-user-edit"></i> Edit User</h3>
        <a href="<?= url('user') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="<?= url('user/update/' . $userData['id_user']) ?>" method="POST">
            <div class="form-group">
                <label for="nama_lengkap"><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                       value="<?= htmlspecialchars($userData['nama_lengkap']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="username"><i class="fas fa-at"></i> Username</label>
                <input type="text" class="form-control" id="username" name="username" 
                       value="<?= htmlspecialchars($userData['username']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Kosongkan jika tidak ingin mengubah password">
                <small>Kosongkan jika tidak ingin mengubah password</small>
            </div>
            
            <div class="form-group">
                <label for="role"><i class="fas fa-user-tag"></i> Role</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" <?= $userData['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="petugas" <?= $userData['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                    <option value="owner" <?= $userData['role'] === 'owner' ? 'selected' : '' ?>>Owner</option>
                </select>
            </div>
            
            <div class="flex gap-10">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="<?= url('user') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>