<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Set default period if not set
$period = isset($_GET['period']) ? $_GET['period'] : 'today';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Adjust dates based on period
switch ($period) {
    case 'today':
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        break;
    case 'week':
        $start_date = date('Y-m-d', strtotime('monday this week'));
        $end_date = date('Y-m-d', strtotime('sunday this week'));
        break;
    case 'month':
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        break;
    case 'custom':
        // Use the provided dates
        break;
}

// Get statistics
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_queues,
        SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as waiting,
        SUM(CASE WHEN status = 'dipanggil' THEN 1 ELSE 0 END) as called,
        SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as completed
    FROM queues 
    WHERE queue_date BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$stats = $stmt->fetch();

// Get queues by polyclinic
$stmt = $pdo->prepare("
    SELECT 
        polyclinic,
        COUNT(*) as total,
        SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as waiting,
        SUM(CASE WHEN status = 'dipanggil' THEN 1 ELSE 0 END) as called,
        SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as completed
    FROM queues 
    WHERE queue_date BETWEEN ? AND ?
    GROUP BY polyclinic
    ORDER BY total DESC
");
$stmt->execute([$start_date, $end_date]);
$polyclinic_stats = $stmt->fetchAll();

// Get daily stats for chart
$stmt = $pdo->prepare("
    SELECT 
        queue_date,
        COUNT(*) as total
    FROM queues 
    WHERE queue_date BETWEEN ? AND ?
    GROUP BY queue_date
    ORDER BY queue_date
");
$stmt->execute([$start_date, $end_date]);
$daily_stats = $stmt->fetchAll();

// Prepare data for chart
$chart_labels = [];
$chart_data = [];

foreach ($daily_stats as $day) {
    $chart_labels[] = date('d M', strtotime($day['queue_date']));
    $chart_data[] = $day['total'];
}
?>

<div class="container mt-4">
    <h2>Laporan dan Statistik</h2>
    
    <!-- Filter Section -->
    <div class="card mt-4">
        <div class="card-header bg-secondary text-white">
            <h5>Filter Laporan</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="reports.php">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="period" class="form-label">Periode</label>
                            <select class="form-select" id="period" name="period" onchange="toggleCustomDates()">
                                <option value="today" <?= $period == 'today' ? 'selected' : '' ?>>Hari Ini</option>
                                <option value="week" <?= $period == 'week' ? 'selected' : '' ?>>Minggu Ini</option>
                                <option value="month" <?= $period == 'month' ? 'selected' : '' ?>>Bulan Ini</option>
                                <option value="custom" <?= $period == 'custom' ? 'selected' : '' ?>>Kustom</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3" id="start_date_container" style="<?= $period != 'custom' ? 'display: none;' : '' ?>">
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $start_date ?>">
                        </div>
                    </div>
                    <div class="col-md-3" id="end_date_container" style="<?= $period != 'custom' ? 'display: none;' : '' ?>">
                        <div class="mb-3">
                            <label for="end_date" class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $end_date ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 d-grid">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Summary Statistics -->
    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5>Total Antrian</h5>
                    <h2><?= $stats['total_queues'] ?></h2>
                    <p>Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h5>Menunggu</h5>
                    <h2><?= $stats['waiting'] ?></h2>
                    <p><?= $stats['total_queues'] > 0 ? round(($stats['waiting'] / $stats['total_queues']) * 100, 1) : 0 ?>%</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h5>Dipanggil</h5>
                    <h2><?= $stats['called'] ?></h2>
                    <p><?= $stats['total_queues'] > 0 ? round(($stats['called'] / $stats['total_queues']) * 100, 1) : 0 ?>%</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5>Selesai</h5>
                    <h2><?= $stats['completed'] ?></h2>
                    <p><?= $stats['total_queues'] > 0 ? round(($stats['completed'] / $stats['total_queues']) * 100, 1) : 0 ?>%</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Trend Antrian Harian</h5>
                </div>
                <div class="card-body">
                    <canvas id="dailyChart" width="400" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Distribusi Poliklinik</h5>
                </div>
                <div class="card-body">
                    <canvas id="polyclinicChart" width="400" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detailed Report -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5>Laporan Detail per Poliklinik</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Poliklinik</th>
                            <th>Total</th>
                            <th>Menunggu</th>
                            <th>Dipanggil</th>
                            <th>Selesai</th>
                            <th>% Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($polyclinic_stats) > 0): ?>
                            <?php foreach ($polyclinic_stats as $poly): ?>
                                <tr>
                                    <td><?= $poly['polyclinic'] ?></td>
                                    <td><?= $poly['total'] ?></td>
                                    <td><?= $poly['waiting'] ?></td>
                                    <td><?= $poly['called'] ?></td>
                                    <td><?= $poly['completed'] ?></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: <?= $poly['total'] > 0 ? ($poly['completed'] / $poly['total'] * 100) : 0 ?>%" 
                                                 aria-valuenow="<?= $poly['completed'] ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="<?= $poly['total'] ?>">
                                                <?= $poly['total'] > 0 ? round(($poly['completed'] / $poly['total'] * 100), 1) : 0 ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data untuk periode yang dipilih.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Export Button -->
            <div class="mt-3">
                <a href="../process/export_report.php?period=<?= $period ?>&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-success">
                    <i class="bi bi-download"></i> Export ke Excel
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Toggle custom date inputs based on period selection
    function toggleCustomDates() {
        const period = document.getElementById('period').value;
        const startDateContainer = document.getElementById('start_date_container');
        const endDateContainer = document.getElementById('end_date_container');
        
        if (period === 'custom') {
            startDateContainer.style.display = 'block';
            endDateContainer.style.display = 'block';
        } else {
            startDateContainer.style.display = 'none';
            endDateContainer.style.display = 'none';
        }
    }
    
    // Daily Chart
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    const dailyChart = new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'Jumlah Antrian',
                data: <?= json_encode($chart_data) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Trend Antrian Harian'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    
    // Polyclinic Chart
    const polyCtx = document.getElementById('polyclinicChart').getContext('2d');
    const polyclinicChart = new Chart(polyCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($polyclinic_stats, 'polyclinic')) ?>,
            datasets: [{
                label: 'Total Antrian',
                data: <?= json_encode(array_column($polyclinic_stats, 'total')) ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Distribusi Antrian per Poliklinik'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

<?php include_once '../includes/footer.php'; ?>