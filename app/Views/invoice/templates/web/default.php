<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- HEADER -->
            <div class="row mb-4">
                <div class="col-md-8 d-flex align-items-center">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="<?= base_url('uploads/logo/' . $company['logo']) ?>" height="70" class="me-3">
                    <?php endif; ?>

                    <div>
                        <h5 class="mb-1 fw-bold"><?= $company['nama_company'] ?></h5>
                        <small>
                            <?= $company['alamat'] ?><br>
                            Telp : <?= $company['telepon'] ?><br>
                        </small>
                    </div>
                </div>

                <div class="col-md-4 text-end">
                    <h4 class="fw-bold">INVOICE</h4>
                    <div><strong><?= $invoice['nomor_invoice'] ?></strong></div>
                    <div>Tanggal : <?= $invoice['tanggal'] ?></div>
                    <div>Jatuh Tempo : <?= $invoice['due_date'] ?></div>
                </div>
            </div>

            <!-- TITLE -->
            <div class="text-center mb-4">
                <h5 class="fw-bold">TAGIHAN / INVOICE</h5>
            </div>

            <!-- CUSTOMER -->
            <div class="border rounded p-3 mb-4 bg-light">
                <strong>Kepada:</strong><br>
                <strong><?= $customer['nama_customer'] ?></strong><br>
                Alamat : <?= $customer['alamat'] ?><br>
                No HP : <?= $customer['telepon'] ?>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Deskripsi</th>
                            <th width="10%">Qty</th>
                            <th width="20%">Harga</th>
                            <th width="20%">Subtotal</th>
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

            <!-- FOOTER -->
            <div class="mt-4">
                <div class="text-end" style="margin-top: 100px;">
                    Hormat kami,<br><br><br>
                    <strong><?= $company['nama_company'] ?></strong>
                </div>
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