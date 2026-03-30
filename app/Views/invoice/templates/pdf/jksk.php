<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .header-table td {
            vertical-align: top;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
        }

        .invoice-title {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 6px;
        }

        hr {
            border: 1px solid #000;
            margin: 15px 0;
        }

        .info-table td {
            padding: 2px 0;
        }

        .table-item th,
        .table-item td {
            border: 1px solid #000;
            padding: 6px;
        }

        .table-item th {
            text-align: center;
        }

        .total-row td {
            font-weight: bold;
        }

        .footer {
            margin-top: 80px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td width="60%">
                <?php if (!empty($company['logo'])): ?>
                    <img src="<?= FCPATH . 'uploads/logo/' . $company['logo'] ?>" height="80"><br>
                <?php endif; ?>

                <div class="company-name"><?= $company['nama_company'] ?></div>
                <small>
                    <?= $company['alamat'] ?><br>
                    <?= $company['telepon'] ?>
                </small>
            </td>

            <td width="40%" class="text-right">
                <div class="invoice-title">INVOICE</div>
            </td>
        </tr>
    </table>

    <hr>

    <!-- INFO -->
    <table>
        <tr>
            <td width="65%">
                <table class="info-table">
                    <tr>
                        <td width="60">Yth</td>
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
            </td>

            <td width="35%">
                <table class="info-table">
                    <tr>
                        <td width="80">Invoice No</td>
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
            </td>
        </tr>
    </table>

    <!-- TABLE -->
    <table class="table-item" style="margin-top:20px;">
        <thead>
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
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_jasa'] ?></td>
                    <td><?= $d['qty'] ?></td>
                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>

            <!-- TOTAL -->
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL</td>
                <td class="text-right">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer text-right">
        Hormat kami,<br><br><br>
        <strong><?= $company['nama_company'] ?></strong>
    </div>

</body>

</html>