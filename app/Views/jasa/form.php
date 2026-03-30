<div class="card card-custom p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><?= isset($jasa) ? 'Edit Jasa' : 'Tambah Jasa' ?></h5>
        <a href="/jasa" class="btn btn-light btn-sm">Kembali</a>
    </div>

    <!-- ERROR GLOBAL -->
    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post"
        action="<?= isset($jasa)
                    ? '/jasa/update/' . $jasa['id_jasa']
                    : '/jasa/store' ?>">

        <div class="row">

            <!-- NAMA JASA -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Jasa</label>
                <input type="text"
                    name="nama_jasa"
                    class="form-control <?= session('errors.nama_jasa') ? 'is-invalid' : '' ?>"
                    value="<?= old('nama_jasa', $jasa['nama_jasa'] ?? '') ?>"
                    placeholder="Contoh: Service AC">

                <div class="invalid-feedback">
                    <?= session('errors.nama_jasa') ?>
                </div>
            </div>

            <!-- HARGA -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga</label>
                <input type="number"
                    name="harga"
                    class="form-control <?= session('errors.harga') ? 'is-invalid' : '' ?>"
                    value="<?= old('harga', $jasa['harga'] ?? '') ?>"
                    placeholder="Contoh: 100000">

                <div class="invalid-feedback">
                    <?= session('errors.harga') ?>
                </div>
            </div>

        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">
                <?= isset($jasa) ? 'Update' : 'Simpan' ?>
            </button>
        </div>

    </form>

</div>