<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- ========================= -->
    <!-- SUMMARY -->
    <!-- ========================= -->
    <div class="row g-4">

        <div class="col-md-3">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-muted">Customer</div>
                        <h4 class="fw-bold"><?= $totalCustomer ?></h4>
                    </div>
                    <i class="bi bi-people fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-muted">Jasa</div>
                        <h4 class="fw-bold"><?= $totalJasa ?></h4>
                    </div>
                    <i class="bi bi-briefcase fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-muted">Invoice</div>
                        <h4 class="fw-bold"><?= $totalInvoice ?></h4>
                    </div>
                    <i class="bi bi-receipt fs-2 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-muted">Revenue</div>
                        <h4 class="fw-bold text-success">
                            Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
                        </h4>
                    </div>
                    <i class="bi bi-cash-stack fs-2 text-danger"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- ========================= -->
    <!-- KPI + TOP CUSTOMER -->
    <!-- ========================= -->
    <div class="row mt-4 g-4">

        <!-- KPI BULAN INI -->
        <div class="col-md-6">
            <div class="card card-custom p-4">
                <h5 class="mb-3">
                    <i class="bi bi-graph-up text-primary me-2"></i>
                    Performa Bulan Ini
                </h5>

                <div class="d-flex justify-content-between mb-2">
                    <span>Invoice</span>
                    <b><?= $invoiceBulanIni ?></b>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Revenue</span>
                    <b class="text-success">
                        Rp <?= number_format($revenueBulanIni, 0, ',', '.') ?>
                    </b>
                </div>
            </div>
        </div>

        <!-- TOP CUSTOMER -->
        <div class="col-md-6">
            <div class="card card-custom p-4">
                <h5 class="mb-3">
                    <i class="bi bi-trophy text-warning me-2"></i>
                    Top Customer
                </h5>

                <table class="table table-sm">
                    <tbody>
                        <?php foreach ($topCustomer as $i => $c): ?>
                            <tr>
                                <td>
                                    <?= esc($c['nama_customer']) ?>
                                    <?= $i == 0 ? '🔥' : '' ?>
                                </td>
                                <td class="text-end">
                                    Rp <?= number_format($c['total'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ========================= -->
    <!-- RECENT INVOICE -->
    <!-- ========================= -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom p-4">
                <h5 class="mb-3">Invoice Terbaru</h5>

                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (!empty($recentInvoices)): ?>
                            <?php foreach ($recentInvoices as $inv): ?>
                                <tr>
                                    <td><?= $inv['nomor_invoice'] ?></td>
                                    <td><?= esc($inv['nama_customer']) ?></td>
                                    <td>Rp <?= number_format($inv['total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data</td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ========================= -->
    <!-- CHART -->
    <!-- ========================= -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-custom p-4">
                <h5 class="mb-3">
                    <i class="bi bi-graph-up-arrow text-primary me-2"></i>
                    Revenue Bulanan
                </h5>

                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

</div>

<!-- ========================= -->
<!-- CHART SCRIPT -->
<!-- ========================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('revenueChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                data: <?= json_encode($chartData) ?>,
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(13,110,253,0.1)',
                borderColor: '#0d6efd'
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>

<style>
    .card-custom {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
</style>

<?= $this->endSection(); ?>