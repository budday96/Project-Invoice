<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- HEADER CENTER -->
            <div class="text-center mb-4">
                <?php if (!empty($company['logo'])): ?>
                    <img src="<?= base_url('uploads/logo/' . $company['logo']) ?>" height="80">
                <?php endif; ?>

                <h4 class="fw-bold mt-2 text-uppercase"><?= $company['nama_company'] ?></h4>
                <small>
                    <?= $company['alamat'] ?><br>
                    Telp : <?= $company['telepon'] ?><br>
                </small>
            </div>

            <!-- TITLE -->
            <div class="text-center mb-4">
                <h5 class="fw-bold" style="letter-spacing: 3px;">INVOICE</h5>
                <div><?= $invoice['nomor_invoice'] ?></div>
            </div>

            <!-- CUSTOMER -->
            <div class="mb-4">
                Kepada : </><br>
                <?= $customer['nama_customer'] ?></><br>
                <?= $customer['alamat'] ?><br>
                <?= $customer['telepon'] ?>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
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
                Jatuh Tempo :</> <?= $invoice['due_date'] ?>
            </div>

            <!-- FOOTER -->
            <div class="mt-4">

                <div class="text-end mt-5">
                    <?= date('d F Y') ?><br><br><br>
                    <?= $company['nama_company'] ?></>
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