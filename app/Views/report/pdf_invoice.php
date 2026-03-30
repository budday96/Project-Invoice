<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
            margin: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        h2 {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>

    <h2>Laporan Invoice Tahun <?= $tahun ?></h2>

    <!-- CUSTOMER -->
    <h4>Rekap Customer</h4>
    <table>
        <thead>
            <tr>
                <th>Customer</th>
                <th>Invoice</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customer as $c): ?>
                <tr>
                    <td><?= $c['nama_customer'] ?></td>
                    <td class="text-center"><?= $c['jumlah_invoice'] ?></td>
                    <td class="text-right">
                        Rp <?= number_format($c['total'], 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- BULANAN -->
    <h4>Rekap Bulanan</h4>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Invoice</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $bulanNama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            ?>

            <?php foreach ($bulanan as $i => $b): ?>
                <tr>
                    <td><?= $bulanNama[$i - 1] ?></td>
                    <td class="text-center"><?= $b['jumlah_invoice'] ?></td>
                    <td class="text-right">
                        Rp <?= number_format($b['total'], 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr>
                <th>TOTAL</th>
                <th class="text-center"><?= $totalInvoice ?></th>
                <th class="text-right">
                    Rp <?= number_format($grandTotal, 0, ',', '.') ?>
                </th>
            </tr>
        </tbody>
    </table>

</body>

</html>