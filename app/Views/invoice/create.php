<?= $this->extend('layout/admin_template/index'); ?>
<?= $this->section('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 Bootstrap 5 Theme -->
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
    }
</style>

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">➕ Buat Invoice</h5>
        </div>

        <div class="card-body">

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/invoice/store" method="post">

                <!-- ===================== -->
                <!-- HEADER -->
                <!-- ===================== -->
                <div class="row mb-4">

                    <div class="col-md-4">
                        <label>Customer</label>
                        <select name="id_customer" id="customer" class="form-select" required></select>
                    </div>

                    <div class="col-md-4">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label>Jatuh Tempo</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>

                </div>

                <!-- ===================== -->
                <!-- DETAIL JASA -->
                <!-- ===================== -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="table-jasa">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40%">Jasa</th>
                                <th style="width:15%">Harga</th>
                                <th style="width:15%">Qty</th>
                                <th style="width:20%">Subtotal</th>
                                <th style="width:10%">
                                    <button type="button" class="btn btn-success btn-sm" id="addRow">+</button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>
                                    <select name="id_jasa[]" class="form-select jasa-select" required></select>
                                </td>
                                <td>
                                    <input type="text" class="form-control harga" readonly>
                                </td>
                                <td>
                                    <input type="number" name="qty[]" class="form-control qty" value="1" min="1">
                                </td>
                                <td>
                                    <input type="text" class="form-control subtotal" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm removeRow">x</button>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- ===================== -->
                <!-- TOTAL -->
                <!-- ===================== -->
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6 text-end">
                        <h4>Total: <span id="grandTotal">0</span></h4>
                    </div>
                </div>

                <!-- ===================== -->
                <!-- SUBMIT -->
                <!-- ===================== -->
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Invoice
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->section('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {

        function formatRupiah(angka) {
            angka = angka || 0;
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // =====================
        // CUSTOMER
        // =====================
        $('#customer').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Cari Customer...',
            minimumInputLength: 0,
            ajax: {
                url: "<?= base_url('/customer/search') ?>",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term || '' // penting!
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });

        // 🔥 trigger load saat klik
        $('#customer').on('select2:open', function() {
            let select = $(this);
            setTimeout(() => {
                $('.select2-search__field').trigger('input');
            }, 100);
        });

        // =====================
        // INIT JASA
        // =====================
        function initJasaSelect(el) {
            $(el).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Cari Jasa...',
                minimumInputLength: 0,
                ajax: {
                    url: "<?= base_url('/jasa/search') ?>",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term || ''
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            });

            // 🔥 auto load saat buka
            $(el).on('select2:open', function() {
                setTimeout(() => {
                    $('.select2-search__field').trigger('input');
                }, 100);
            });
        }

        initJasaSelect($('.jasa-select'));

        // =====================
        // HITUNG
        // =====================
        function hitung() {
            let total = 0;

            $('#table-jasa tbody tr').each(function() {
                let harga = $(this).find('.harga').data('value') || 0;
                let qty = parseInt($(this).find('.qty').val()) || 0;

                let subtotal = harga * qty;

                $(this).find('.subtotal').val(formatRupiah(subtotal));

                total += subtotal;
            });

            $('#grandTotal').text(formatRupiah(total));
        }

        // =====================
        // PILIH JASA
        // =====================
        $(document).on('select2:select', '.jasa-select', function(e) {

            let data = e.params.data;
            let row = $(this).closest('tr');

            // ⚠️ ambil harga dari backend
            let harga = data.harga || 0;

            row.find('.harga')
                .val(formatRupiah(harga))
                .data('value', harga);

            hitung();
        });

        // =====================
        // QTY CHANGE
        // =====================
        $(document).on('keyup change', '.qty', function() {
            hitung();
        });

        // =====================
        // ADD ROW
        // =====================
        $('#addRow').click(function() {

            let firstRow = $('#table-jasa tbody tr:first');

            // ❗ destroy select2 dulu
            firstRow.find('.jasa-select').select2('destroy');

            // clone bersih
            let row = firstRow.clone();

            // aktifkan kembali select2 di row pertama
            initJasaSelect(firstRow.find('.jasa-select'));

            // reset value row baru
            row.find('input').val('');
            row.find('.harga').data('value', 0);
            row.find('.qty').val(1);
            row.find('.subtotal').val('');

            // kosongkan select
            row.find('.jasa-select').empty().val(null);

            $('#table-jasa tbody').append(row);

            // init select2 untuk row baru
            initJasaSelect(row.find('.jasa-select'));

        });

        // =====================
        // REMOVE ROW
        // =====================
        $(document).on('click', '.removeRow', function() {

            if ($('#table-jasa tbody tr').length > 1) {
                $(this).closest('tr').remove();
                hitung();
            }

        });

    });
</script>

<?= $this->endSection(); ?>

<?= $this->endSection(); ?>