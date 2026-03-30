<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Jasa</h4>
    <a href="/jasa/create" class="btn btn-primary btn-sm">+ Tambah Jasa</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive rounded mb-3">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0 datatable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Jasa</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($jasa as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $j['nama_jasa'] ?></td>
                                <td><?= number_format($j['harga']) ?></td>
                                <td>
                                    <div class="d-flex gap-3">

                                        <a href="/jasa/edit/<?= $j['id_jasa'] ?>"
                                            class="text-primary"
                                            title="Edit">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </a>

                                        <form action="/jasa/delete/<?= $j['id_jasa'] ?>" method="post" class="d-inline form-delete">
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