<?= $this->extend('layout/admin_template/index'); ?>

<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Customer</h4>
    <a href="/customer/create" class="btn btn-primary btn-sm">+ Tambah Customer</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive rounded mb-3">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0 datatable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($customers as $c): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $c['nama_customer'] ?></td>
                                <td><?= $c['telepon'] ?></td>
                                <td>
                                    <div class="d-flex gap-3">

                                        <a href="/customer/edit/<?= $c['id_customer'] ?>"
                                            class="text-primary"
                                            title="Edit">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </a>

                                        <form action="/customer/delete/<?= $c['id_customer'] ?>" method="post" class="d-inline form-delete">
                                            <?= csrf_field() ?>

                                            <button type="submit" class="btn btn-link text-danger p-0 m-0 btn-delete" title="Hapus">
                                                <i class="bi bi-trash fs-5"></i>
                                            </button>
                                        </form>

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