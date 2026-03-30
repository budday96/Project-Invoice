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

        /* HEADER */
        .header td {
            vertical-align: top;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
        }

        .invoice-title {
            font-size: 18px;
            font-weight: bold;
        }

        /* TITLE */
        .title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin: 20px 0;
            letter-spacing: 1px;
        }

        /* TABLE ITEM */
        .table-item th {
            border: 1px solid #999;
            padding: 8px;
            background-color: #f2f2f2;
        }

        .table-item td {
            border: 1px solid #999;
            padding: 8px;
        }

        /* TOTAL */
        .total-table td {
            border: 1px solid #999;
            padding: 8px;
        }

        .total-final {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        /* FOOTER */
        .footer {
            margin-top: 30px;
        }

        .signature {
            margin-top: 100px;
        }

        .table-item th {
            border: 1px solid #999;
            padding: 8px;
            background-color: #e9ecef;
            text-align: center;
        }

        .table-item td {
            border: 1px solid #999;
            padding: 8px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <table class="header">
        <tr>
            <td width="60%">
                <table>
                    <tr>
                        <td width="50">
                            <?php if (!empty($company['logo'])): ?>
                                <img src="<?= FCPATH . 'uploads/logo/' . $company['logo'] ?>" height="70">
                            <?php endif; ?>
                        </td>
                        <td style="vertical-align: middle; padding-left: 15px;">
                            <div class="company-name"><?= $company['nama_company'] ?></div>
                            <?= $company['alamat'] ?><br>
                            Telp: <?= $company['telepon'] ?><br>
                        </td>
                    </tr>
                </table>
            </td>

            <td width="40%" class="text-right">
                <div class="invoice-title">INVOICE</div>
                <strong><?= $invoice['nomor_invoice'] ?></strong><br>
                Tanggal : <?= $invoice['tanggal'] ?><br>
                Jatuh Tempo : <?= $invoice['due_date'] ?>
            </td>
        </tr>
    </table>

    <!-- TITLE -->
    <div class="title">TAGIHAN / INVOICE</div>

    <!-- CUSTOMER -->
    <div style="margin-bottom: 20px;">
        <strong>Kepada:</strong><br>
        <strong><?= $customer['nama_customer'] ?></strong><br>
        <?= $customer['alamat'] ?><br>
        <?= $customer['telepon'] ?>
    </div>

    <table class="table-item">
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
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $d['nama_jasa'] ?></td>
                    <td class="text-center"><?= $d['qty'] ?></td>
                    <td class="text-right">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>

            <!-- TOTAL ROW -->
            <tr>
                <td colspan="4" class="text-right">
                    <strong>TOTAL</strong>
                </td>
                <td class="text-right">
                    <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">

        <div class="signature">
            Hormat kami,<br><br><br>
            <strong><?= $company['nama_company'] ?></strong>
        </div>
    </div>

</body>

</html>