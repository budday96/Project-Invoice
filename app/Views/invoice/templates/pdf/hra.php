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

        .header td {
            vertical-align: top;
        }

        .company-name {
            font-weight: bold;
            font-size: 14px;
        }

        .invoice-title {
            font-weight: bold;
            font-size: 18px;
        }

        .info-table td {
            padding: 2px 0;
        }

        .box {
            background: #f2f2f2;
            padding: 10px;
            margin-top: 15px;
        }

        .table-item th {
            border-bottom: 2px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .table-item td {
            border-bottom: 1px solid #eee;
            padding: 8px;
        }

        .total-box {
            width: 250px;
            margin-top: 15px;
            float: right;
            background: #f2f2f2;
            padding: 10px;
        }

        .total-amount {
            font-weight: bold;
            text-align: right;
        }

        .footer {
            margin-top: 50px;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <table width="100%" style="margin-bottom:20px;">
        <tr>

            <!-- LEFT -->
            <td width="80%" valign="middle">

                <?php if (!empty($company['logo'])): ?>
                    <img src="<?= FCPATH . 'uploads/logo/' . $company['logo'] ?>" height="60" style="margin-bottom:5px;">
                <?php endif; ?>

                <div style="font-weight:bold; font-size:14px; margin-bottom:3px;">
                    <?= $company['nama_company'] ?>
                </div>

                <div style="font-size:11px; color:#666; line-height:1.4;">
                    <?= $company['alamat'] ?><br>
                    <?= $company['telepon'] ?>
                </div>

            </td>

            <!-- RIGHT -->
            <td width="20%" valign="middle" align="right">

                <div style="font-weight:bold; font-size:18px; margin-bottom:8px;">
                    INVOICE
                </div>

                <table style="margin-left:auto;">
                    <tr>
                        <td align="left" style="padding-right:5px;">No</td>
                        <td style="padding-right:5px;">:</td>
                        <td><?= $invoice['nomor_invoice'] ?></td>
                    </tr>
                    <tr>
                        <td align="right" style="padding-right:5px;">Tanggal</td>
                        <td style="padding-right:5px;">:</td>
                        <td><?= $invoice['tanggal'] ?></td>
                    </tr>
                </table>

            </td>

        </tr>
    </table>

    <!-- CUSTOMER -->
    <div class="box">
        <strong>Kepada:</strong><br>
        <?= $customer['nama_customer'] ?><br>
        <?= $customer['alamat'] ?>
    </div>

    <!-- TABLE -->
    <table class="table-item" style="margin-top:15px;">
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
        </tbody>
    </table>

    <!-- TOTAL -->
    <div class="total-box">
        <strong>Total:</strong>
        <div class="total-amount">
            Rp <?= number_format($total, 0, ',', '.') ?>
        </div>
    </div>

    <div class="clear"></div>

    <!-- FOOTER -->
    <div class="footer">

        <div class="text-right">
            Hormat kami,<br><br><br>
            <strong><?= $company['nama_company'] ?></strong>
        </div>
    </div>

</body>

</html>