<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- HEADER -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="<?= base_url('uploads/logo/' . $company['logo']) ?>" height="60">
                    <?php endif; ?>
                </div>
                <div class="col-md-6 text-end">
                    <h5 class="fw-bold">INVOICE</h5>
                    No : <?= $invoice['nomor_invoice'] ?><br>
                    Tanggal : <?= $invoice['tanggal'] ?>
                </div>
            </div>

            <!-- TO & FROM -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="border p-3 h-100">
                        To:</><br>
                        <?= $customer['nama_customer'] ?></strong><br>
                        <?= $customer['alamat'] ?><br>
                        <?= $customer['telepon'] ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border p-3 h-100">
                        From:</strong><br>
                        <?= $company['nama_company'] ?></strong><br>
                        <?= $company['alamat'] ?><br>
                        <?= $company['telepon'] ?>
                    </div>
                </div>
            </div>

            <!-- INFO TABLE -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>INVOICE NUMBER</th>
                            <th>DATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $invoice['nomor_invoice'] ?></td>
                            <td><?= $invoice['tanggal'] ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- ITEM TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Deskripsi</th>
                            <th width="10%">Qty</th>
                            <th width="20%">Harga</th>
                            <th width="20%">Total</th>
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
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $d['nama_jasa'] ?></td>
                                <td class="text-center"><?= $d['qty'] ?></td>
                                <td class="text-end">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                <td class="text-end">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <!-- TOTAL -->
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">TOTAL</td>
                            <td class="text-end text-primary">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- DUE DATE -->
            <div class="mt-2">
                Jatuh Tempo : </strong> <?= $invoice['due_date'] ?>
            </div>

            <!-- FOOTER -->
            <div style="margin-top: 100px;">
                <div class=" text-left mt-5">
                    Disetujui oleh,<br><br><br>
                    <?= $company['nama_company'] ?></strong>
                </div>
            </div>

            <!-- ACTION -->
            <div class="mt-4 text-start">
                <a href="/invoice/pdf/<?= $invoice['id_invoice'] ?>" target="_blank" class="btn btn-danger">
                    🖨️ Cetak PDF
                </a>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>