<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
        }

        .container {
            padding: 30px 40px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* HEADER CENTER */
        .header-center {
            text-align: center;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-top: 10px;
        }

        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 4px;
            margin-top: 20px;
        }

        .invoice-number {
            margin-top: 5px;
            margin-bottom: 20px;
        }

        /* CUSTOMER */
        .customer {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-item th,
        .table-item td {
            border: 1px solid #000;
            padding: 6px;
        }

        .table-item th {
            text-align: center;
            font-weight: bold;
        }

        /* TOTAL */
        .total-row td {
            font-weight: bold;
        }

        /* FOOTER */
        .footer {
            margin-top: 100px;
        }

        .signature {
            text-align: right;
            margin-top: 60px;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- HEADER CENTER -->
        <div class="header-center">
            <?php if (!empty($company['logo'])): ?>
                <img src="<?= FCPATH . 'uploads/logo/' . $company['logo'] ?>" height="80">
            <?php endif; ?>

            <div class="company-name"><?= strtoupper($company['nama_company']) ?></div>
            <?= $company['alamat'] ?><br>
            Telp : <?= $company['telepon'] ?><br>
        </div>

        <!-- TITLE -->
        <div class="text-center">
            <div class="invoice-title">INVOICE</div>
            <div class="invoice-number"><?= $invoice['nomor_invoice'] ?></div>
        </div>

        <!-- CUSTOMER -->
        <div class="customer">
            Kepada:</><br>
            <?= $customer['nama_customer'] ?></strong><br>
            <?= $customer['alamat'] ?><br>
            <?= $customer['telepon'] ?>
        </div>

        <!-- TABLE -->
        <table class="table-item">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Deskripsi</th>
                    <th width="10%">Qty</th>
                    <th width="20%">Harga</th>
                    <th width="20%">Total</th>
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

                <!-- TOTAL -->
                <tr class="total-row">
                    <td colspan="4" class="text-right">TOTAL</td>
                    <td class="text-right">
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- DUE DATE (DI BAWAH TABLE) -->
        <div style="margin-top: 20px;">
            Jatuh Tempo: <?= $invoice['due_date'] ?>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <table width="100%">
                <tr>
                    <td width="50%" class="signature">
                        <?= date('d F Y') ?><br><br><br><br>
                        <?= $company['nama_company'] ?></>
                    </td>
                </tr>
            </table>
        </div>

    </div>

</body>

</html>