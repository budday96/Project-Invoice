<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <!-- LEFT: TITLE -->
        <div>
            <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-line-fill text-primary"></i>
                Rekap Invoice
            </h4>
            <small class="text-muted">Laporan ringkasan invoice per tahun</small>
        </div>

        <!-- RIGHT: ACTION -->
        <div class="d-flex align-items-center gap-2 flex-wrap">

            <!-- FILTER -->
            <form method="get" class="me-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-funnel-fill text-primary"></i>
                    </span>
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        <?php foreach ($tahunList as $t): ?>
                            <option value="<?= $t['tahun'] ?>" <?= $t['tahun'] == $tahun ? 'selected' : '' ?>>
                                Tahun <?= $t['tahun'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>

            <!-- EXPORT BUTTON GROUP -->
            <div class="btn-group gap-1">

                <a href="/report/exportPdf?tahun=<?= $tahun ?>" target="_blank" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i>
                    PDF
                </a>

                <a href="/report/exportExcel?tahun=<?= $tahun ?>" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i>
                    Excel
                </a>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <!-- REKAP CUSTOMER -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center mb-4">
                    <div class="fw-semibold">
                        <i class="fas fa-users text-primary me-2"></i> Rekap Tahunan per Customer
                    </div>
                    <span class="badge bg-primary"><?= count($customer) ?> Customer</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0 datatable">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Customer</th>
                                    <th class="text-center">Invoice</th>
                                    <th class="text-end pe-3">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customer as $c): ?>
                                    <tr>
                                        <td class="ps-3 fw-medium"><?= esc($c['nama_customer']) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary">
                                                <?= $c['jumlah_invoice'] ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-3 fw-semibold text-success">
                                            Rp <?= number_format($c['total'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- REKAP BULANAN -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-calendar-alt text-primary me-2"></i>
                    Rekap Bulanan
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Bulan</th>
                                    <th>Invoice</th>
                                    <th class="text-end pe-3">Total</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $bulanNama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                                ?>

                                <?php foreach ($bulanan as $i => $b): ?>
                                    <tr>
                                        <td class="text-center fw-medium"><?= $bulanNama[$i - 1] ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-info-subtle text-info">
                                                <?= $b['jumlah_invoice'] ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-3 fw-semibold text-success">
                                            Rp <?= number_format($b['total'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <!-- TOTAL -->
                                <tr class="table-primary fw-bold">
                                    <td class="text-center">TOTAL</td>
                                    <td class="text-center"><?= $totalInvoice ?></td>
                                    <td class="text-end pe-3">
                                        Rp <?= number_format($grandTotal, 0, ',', '.') ?>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection(); ?>