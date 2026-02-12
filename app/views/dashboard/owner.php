<?php include __DIR__ . '/../layouts/header.php'; ?>

<!-- Revenue Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon success">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-value">Rp <?= number_format($revenueToday ?? 0, 0, ',', '.') ?></div>
        <div class="stat-label">Pendapatan Hari Ini</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon primary">
                <i class="fas fa-calendar-week"></i>
            </div>
        </div>
        <div class="stat-value">Rp <?= number_format($revenueThisMonth ?? 0, 0, ',', '.') ?></div>
        <div class="stat-label">Pendapatan Bulan Ini</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-icon danger">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        <div class="stat-value">Rp <?= number_format($revenueThisYear ?? 0, 0, ',', '.') ?></div>
        <div class="stat-label">Pendapatan Tahun Ini</div>
    </div>
</div>

<!-- Daily Revenue Chart -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-chart-line"></i> Pendapatan Harian (7 Hari Terakhir)</h3>
    </div>
    <div class="card-body">
        <?php if (!empty($dailyRevenue)): ?>
            <canvas id="dailyRevenueChart" style="max-height: 300px;"></canvas>
            <script>
                const dailyData = <?= json_encode($dailyRevenue) ?>;
                const dailyLabels = dailyData.map(item => {
                    const date = new Date(item.tanggal);
                    return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
                });
                const dailyValues = dailyData.map(item => item.total);
            </script>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Belum ada data pendapatan.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Monthly Revenue Chart -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-chart-bar"></i> Pendapatan Bulanan (12 Bulan Terakhir)</h3>
    </div>
    <div class="card-body">
        <?php if (!empty($monthlyRevenue)): ?>
            <canvas id="monthlyRevenueChart" style="max-height: 300px;"></canvas>
            <script>
                const monthlyData = <?= json_encode($monthlyRevenue) ?>;
                const monthlyLabels = monthlyData.map(item => {
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                    return months[item.bulan - 1] + ' ' + item.tahun;
                });
                const monthlyValues = monthlyData.map(item => item.total);
            </script>
        <?php else: ?>
            <p style="color: #6b7280; font-style: italic;">Belum ada data pendapatan bulanan.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Access -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-file-alt"></i> Laporan</h3>
    </div>
    <div class="card-body">
        <div class="flex gap-10">
            <a href="<?= url('laporan') ?>" class="btn btn-primary">
                <i class="fas fa-chart-bar"></i> Lihat Laporan Lengkap
            </a>
            <a href="<?= url('laporan/export') ?>" class="btn btn-success">
                <i class="fas fa-download"></i> Export Laporan
            </a>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Create daily revenue chart if data exists
    if (typeof dailyLabels !== 'undefined' && dailyLabels.length > 0) {
        const dailyCtx = document.getElementById('dailyRevenueChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dailyValues,
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }

    // Create monthly revenue chart if data exists
    if (typeof monthlyLabels !== 'undefined' && monthlyLabels.length > 0) {
        const monthlyCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: monthlyValues,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>