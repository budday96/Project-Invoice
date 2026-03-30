<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .border {
            border: 1px solid #000;
        }

        .p-5 {
            padding: 5px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0;
        }

        .section {
            margin-top: 15px;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <table>
        <tr>
            <td width="50%">
                <?php if (!empty($company['logo'])): ?>
                    <img src="<?= FCPATH . 'uploads/logo/' . $company['logo'] ?>" height="60">
                <?php endif; ?>
            </td>
            <td width="50%" class="text-right">
                <div class="title">INVOICE</div>
                No : <?= $invoice['nomor_invoice'] ?><br>
                Tanggal : <?= $invoice['tanggal'] ?>
            </td>
        </tr>
    </table>

    <!-- TO & DELIVERED -->
    <table class="border section">
        <tr>
            <td width="50%" class="border p-5">
                <strong>To:</strong><br>
                <strong><?= $customer['nama_customer'] ?></strong><br>
                <?= $customer['alamat'] ?><br>
                <?= $customer['telepon'] ?>
            </td>
            <td width="50%" class="border p-5">
                <strong>From :</strong><br>
                <strong><?= $company['nama_company'] ?></strong><br>
                <?= $company['alamat'] ?><br>
                <?= $company['telepon'] ?>
            </td>
        </tr>
    </table>

    <!-- INFO -->
    <table class="border section">
        <tr>
            <td class="border p-5 text-center bold">INVOICE NUMBER</td>
            <td class="border p-5 text-center bold">DATE</td>
        </tr>
        <tr>
            <td class="border p-5 text-center"><?= $invoice['nomor_invoice'] ?></td>
            <td class="border p-5 text-center"><?= $invoice['tanggal'] ?></td>
        </tr>
    </table>

    <!-- TABLE ITEM -->
    <table class="border section">
        <thead>
            <tr>
                <th class="border p-5">No</th>
                <th class="border p-5">Description</th>
                <th class="border p-5">Qty</th>
                <th class="border p-5">Harga</th>
                <th class="border p-5">Total</th>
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
                    <td class="border p-5 text-center"><?= $no++ ?></td>
                    <td class="border p-5"><?= $d['nama_jasa'] ?></td>
                    <td class="border p-5 text-center"><?= $d['qty'] ?></td>
                    <td class="border p-5 text-right">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td class="border p-5 text-right">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>

            <!-- TOTAL -->
            <tr>
                <td colspan="4" class="border p-5 text-right bold">TOTAL</td>
                <td class="border p-5 text-right bold">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="section">
        Jatuh Tempo: <?= $invoice['due_date'] ?>
    </div>
    <table class="section">
        <tr>
            <td width="50%" class="text-start">
                <br><br><br>
                Disetujui oleh,<br><br><br>
                <strong><?= $company['nama_company'] ?></strong>
            </td>
        </tr>
    </table>

</body>

</html>