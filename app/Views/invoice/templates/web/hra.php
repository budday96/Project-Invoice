<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <div class="row mb-4 align-items-center">

                <!-- LEFT -->
                <div class="col-md-6">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="<?= base_url('uploads/logo/' . $company['logo']) ?>" height="60" class="mb-2">
                    <?php endif; ?>

                    <h5 class="fw-bold mb-1"><?= $company['nama_company'] ?></h5>

                    <small class="text-muted">
                        <?= $company['alamat'] ?><br>
                        <?= $company['telepon'] ?>
                    </small>
                </div>

                <!-- RIGHT -->
                <div class="col-md-6 text-end">
                    <h4 class="fw-bold text-primary mb-2">INVOICE</h4>

                    <table style="float:right;">
                        <tr>
                            <td class="text-end pe-2">No</strong></td>
                            <td class="pe-2">:</td>
                            <td><?= $invoice['nomor_invoice'] ?></td>
                        </tr>
                        <tr>
                            <td class="text-end pe-2">Tanggal</strong></td>
                            <td class="pe-2">:</td>
                            <td><?= $invoice['tanggal'] ?></td>
                        </tr>
                    </table>
                </div>

            </div>

            <!-- CUSTOMER -->
            <div class="bg-light p-3 rounded mb-4">
                Kepada:</strong><br>
                <?= $customer['nama_customer'] ?><br>
                <?= $customer['alamat'] ?>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table">
                    <thead class="border-bottom">
                        <tr>
                            <th>No</th>
                            <th>Deskripsi</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $total = 0;
                        foreach ($detail as $d):
                            $total += $d['subtotal'];
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $d['nama_jasa'] ?></td>
                                <td><?= $d['qty'] ?></td>
                                <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                <td class="text-end">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TOTAL -->
            <div class="d-flex justify-content-end">
                <div class="bg-light p-3 rounded" style="min-width:250px;">
                    Total:</strong>
                    <div class="text-end fw-bold text-primary">
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </div>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="mt-4">
                Jatuh Tempo: <?= $invoice['due_date'] ?>
            </div>

            <div class="text-end mt-5">
                Hormat kami,<br><br>
                <?= $company['nama_company'] ?></strong>
            </div>

            <!-- ACTION -->
            <div class="mt-4 text-end">
                <a href="/invoice/pdf/<?= $invoice['id_invoice'] ?>" target="_blank" class="btn btn-danger">
                    🖨️ Cetak PDF
                </a>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>