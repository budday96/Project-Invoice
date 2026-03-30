<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- HEADER -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="<?= base_url('uploads/logo/' . $company['logo']) ?>" height="80" class="mb-3">
                    <?php endif; ?>
                    <div>
                        <h5 class="mb-1"><strong><?= $company['nama_company'] ?></strong></h5>
                        <small class="text-muted">
                            <?= $company['alamat'] ?><br>
                            <?= $company['telepon'] ?>
                        </small>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <h2 class="mb-0" style="letter-spacing:8px; font-weight:700; color:#333;">INVOICE</h2>
                </div>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-md-8">
                    <table>
                        <tr>
                            <td width="100">Yth</td>
                            <td width="10">:</td>
                            <td><?= $customer['nama_customer'] ?></td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>:</td>
                            <td><?= $customer['alamat'] ?></td>
                        </tr>
                        <tr>
                            <td>Telp</td>
                            <td>:</td>
                            <td><?= $company['telepon'] ?></td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-4">
                    <table>
                        <tr>
                            <td width="120">Invoice No</td>
                            <td width="10">:</td>
                            <td><?= $invoice['nomor_invoice'] ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td><?= $invoice['tanggal'] ?></td>
                        </tr>
                        <tr>
                            <td>Jatuh Tempo</td>
                            <td>:</td>
                            <td><?= $invoice['due_date'] ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="text-center">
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