<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<div class="row">

    <!-- PROFILE CARD -->
    <div class="col-md-4">
        <div class="card card-custom p-4 text-center">

            <!-- LOGO / INITIAL -->
            <div class="mb-3">
                <?php if (!empty($company['logo'])) : ?>
                    <img src="/uploads/logo/<?= $company['logo'] ?>"
                        class="rounded-circle" width="80">
                <?php else : ?>
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: #0d6efd;
                        color: white;
                        border-radius: 50%;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size: 24px;
                        margin:auto;
                    ">
                        <?= company_initial($company['nama_company']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <h5 class="fw-bold"><?= $company['nama_company'] ?></h5>
            <div class="text-muted">Company Profile</div>

        </div>
    </div>

    <!-- DETAIL -->
    <div class="col-md-8">
        <div class="card card-custom p-4">

            <h5 class="mb-4">Informasi Company</h5>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Nama Company</div>
                <div class="col-md-8 fw-semibold"><?= $company['nama_company'] ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Email</div>
                <div class="col-md-8"><?= $company['email'] ?? '-' ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Telepon</div>
                <div class="col-md-8"><?= $company['telepon'] ?? '-' ?></div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 text-muted">Alamat</div>
                <div class="col-md-8"><?= $company['alamat'] ?? '-' ?></div>
            </div>

            <hr>

            <h6 class="mb-3">Pengaturan Invoice</h6>

            <div class="row mb-2">
                <div class="col-md-4 text-muted">Template View</div>
                <div class="col-md-8"><?= $company['invoice_template_view'] ?? '-' ?></div>
            </div>

            <div class="row">
                <div class="col-md-4 text-muted">Template PDF</div>
                <div class="col-md-8"><?= $company['invoice_template_pdf'] ?? '-' ?></div>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>