<?= $this->extend('layout/admin_template/index'); ?>

<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Invoice</h4>
    <a href="/invoice/create" class="btn btn-primary btn-sm">+ Tambah Invoice</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive rounded mb-3">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0 datatable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($invoice as $i): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $i['nomor_invoice'] ?></td>
                                <td><?= $i['nama_customer'] ?></td>
                                <td><?= number_format($i['total']) ?></td>
                                <td>
                                    <div class="d-flex gap-3 align-items-center">

                                        <!-- DETAIL -->
                                        <a href="/invoice/detail/<?= $i['id_invoice'] ?>"
                                            class="text-primary"
                                            title="Detail">
                                            <i class="bi bi-eye fs-5"></i>
                                        </a>

                                        <!-- PDF -->
                                        <a href="/invoice/pdf/<?= $i['id_invoice'] ?>"
                                            class="text-danger"
                                            title="Download PDF"
                                            target="_blank">
                                            <i class="bi bi-file-earmark-pdf fs-5"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>