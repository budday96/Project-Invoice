<div class="card card-custom p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><?= isset($customer) ? 'Edit Customer' : 'Tambah Customer' ?></h5>
        <a href="/customer" class="btn btn-light btn-sm">Kembali</a>
    </div>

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
        action="<?= isset($customer)
                    ? '/customer/update/' . $customer['id_customer']
                    : '/customer/store' ?>">

        <div class="row">

            <!-- NAMA -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Customer</label>
                <input type="text"
                    name="nama_customer"
                    class="form-control <?= session('errors.nama_customer') ? 'is-invalid' : '' ?>"
                    value="<?= old('nama_customer', $customer['nama_customer'] ?? '') ?>">
                <div class="invalid-feedback">
                    <?= session('errors.nama_customer') ?>
                </div>
            </div>

            <!-- TELEPON -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Telepon</label>
                <input type="text"
                    name="telepon"
                    class="form-control <?= session('errors.telepon') ? 'is-invalid' : '' ?>"
                    value="<?= old('telepon', $customer['telepon'] ?? '') ?>">
                <div class="invalid-feedback">
                    <?= session('errors.telepon') ?>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                    name="email"
                    class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>"
                    value="<?= old('email', $customer['email'] ?? '') ?>">
                <div class="invalid-feedback">
                    <?= session('errors.email') ?>
                </div>
            </div>

            <!-- ALAMAT -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                    class="form-control <?= session('errors.alamat') ? 'is-invalid' : '' ?>"
                    rows="3"><?= old('alamat', $customer['alamat'] ?? '') ?></textarea>
                <div class="invalid-feedback">
                    <?= session('errors.alamat') ?>
                </div>
            </div>

        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">
                <?= isset($customer) ? 'Update' : 'Simpan' ?>
            </button>
        </div>

    </form>

</div>