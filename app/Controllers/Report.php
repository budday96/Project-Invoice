<?php

namespace App\Controllers;

use App\Models\InvoiceModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Report extends BaseController
{
    protected $invoiceModel;

    public function __construct()
    {
        $this->invoiceModel = new InvoiceModel();
    }

    // =========================
    // 📊 REPORT INVOICE
    // =========================
    public function invoice()
    {
        $companyId = session('company_id');
        $tahun = (int) $this->request->getGet('tahun');

        if ($tahun <= 0) {
            $tahun = date('Y');
        }

        $tahunList = $this->invoiceModel
            ->select('YEAR(tanggal) as tahun')
            ->where('company_id', $companyId)
            ->where('tanggal IS NOT NULL')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        // fallback kalau kosong
        if (empty($tahunList)) {
            $tahunList = [
                ['tahun' => date('Y')]
            ];
        }

        // =========================
        // 🔹 REKAP BULANAN
        // =========================
        $bulananRaw = $this->invoiceModel
            ->select('
                MONTH(tanggal) as bulan,
                COUNT(id_invoice) as jumlah_invoice,
                COALESCE(SUM(total),0) as total
            ')
            ->where('company_id', $companyId)
            ->where('tanggal IS NOT NULL')
            ->where('tanggal >=', $tahun . '-01-01')
            ->where('tanggal <=', $tahun . '-12-31')
            ->groupBy('MONTH(tanggal)')
            ->findAll();

        // 🔥 NORMALISASI 12 BULAN
        $bulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulanan[$i] = [
                'jumlah_invoice' => 0,
                'total' => 0
            ];
        }

        foreach ($bulananRaw as $b) {
            $bulan = (int)$b['bulan'];

            $bulanan[$bulan] = [
                'jumlah_invoice' => $b['jumlah_invoice'],
                'total' => $b['total']
            ];
        }

        // =========================
        // 🔹 REKAP CUSTOMER
        // =========================
        $customer = $this->invoiceModel
            ->select('
                customer.id_customer,
                customer.nama_customer,
                COUNT(invoice.id_invoice) as jumlah_invoice,
                SUM(invoice.total) as total
            ')
            ->join('customer', 'customer.id_customer = invoice.id_customer')
            ->where('invoice.company_id', $companyId)
            ->where('YEAR(invoice.tanggal)', $tahun)
            ->groupBy('invoice.id_customer')
            ->orderBy('total', 'DESC')
            ->findAll();

        // =========================
        // 🔹 GRAND TOTAL & TOTAL INVOICE
        // =========================
        $grandTotal = array_sum(array_column($bulanan, 'total'));
        $totalInvoice = array_sum(array_column($bulanan, 'jumlah_invoice'));

        return view('report/invoice', [
            'title' => 'Laporan Invoice',
            'tahun' => $tahun,
            'tahunList' => $tahunList,
            'bulanan' => $bulanan,
            'customer' => $customer,
            'grandTotal' => $grandTotal,
            'totalInvoice' => $totalInvoice
        ]);
    }

    public function exportPdf()
    {
        $companyId = session('company_id');
        $tahun = (int) $this->request->getGet('tahun');

        if ($tahun <= 0) {
            $tahun = date('Y');
        }

        $bulananRaw = $this->invoiceModel
            ->select('
            MONTH(tanggal) as bulan,
            COUNT(id_invoice) as jumlah_invoice,
            COALESCE(SUM(total),0) as total
        ')
            ->where('company_id', $companyId)
            ->where('tanggal >=', $tahun . '-01-01')
            ->where('tanggal <=', $tahun . '-12-31')
            ->groupBy('MONTH(tanggal)')
            ->findAll();

        $bulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulanan[$i] = [
                'jumlah_invoice' => 0,
                'total' => 0
            ];
        }

        foreach ($bulananRaw as $b) {
            $bulanan[$b['bulan']] = $b;
        }

        $customer = $this->invoiceModel
            ->select('
            customer.nama_customer,
            COUNT(invoice.id_invoice) as jumlah_invoice,
            SUM(invoice.total) as total
        ')
            ->join('customer', 'customer.id_customer = invoice.id_customer')
            ->where('invoice.company_id', $companyId)
            ->where('YEAR(invoice.tanggal)', $tahun)
            ->groupBy('invoice.id_customer')
            ->orderBy('total', 'DESC')
            ->findAll();

        $grandTotal = array_sum(array_column($bulanan, 'total'));
        $totalInvoice = array_sum(array_column($bulanan, 'jumlah_invoice'));

        $html = view('report/pdf_invoice', [
            'tahun' => $tahun,
            'bulanan' => $bulanan,
            'customer' => $customer,
            'grandTotal' => $grandTotal,
            'totalInvoice' => $totalInvoice
        ]);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', FCPATH); // penting untuk asset

        $dompdf = new \Dompdf\Dompdf($options);

        // 🔥 bersihkan output buffer
        if (ob_get_length()) ob_end_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $output = $dompdf->output();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="Report-Invoice-' . $tahun . '.pdf"')
            ->setBody($output);
    }

    public function exportExcel()
    {
        $companyId = session('company_id');
        $tahun = (int) $this->request->getGet('tahun');

        if ($tahun <= 0) {
            $tahun = date('Y');
        }

        // =========================
        // DATA CUSTOMER
        // =========================
        $customer = $this->invoiceModel
            ->select('
            customer.nama_customer,
            COUNT(invoice.id_invoice) as jumlah_invoice,
            SUM(invoice.total) as total
        ')
            ->join('customer', 'customer.id_customer = invoice.id_customer')
            ->where('invoice.company_id', $companyId)
            ->where('YEAR(invoice.tanggal)', $tahun)
            ->groupBy('invoice.id_customer')
            ->orderBy('total', 'DESC')
            ->findAll();

        // =========================
        // DATA BULANAN
        // =========================
        $bulananRaw = $this->invoiceModel
            ->select('
            MONTH(tanggal) as bulan,
            COUNT(id_invoice) as jumlah_invoice,
            COALESCE(SUM(total),0) as total
        ')
            ->where('company_id', $companyId)
            ->where('tanggal >=', $tahun . '-01-01')
            ->where('tanggal <=', $tahun . '-12-31')
            ->groupBy('MONTH(tanggal)')
            ->findAll();

        $bulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulanan[$i] = [
                'jumlah_invoice' => 0,
                'total' => 0
            ];
        }

        foreach ($bulananRaw as $b) {
            $bulanan[$b['bulan']] = $b;
        }

        // =========================
        // CREATE EXCEL
        // =========================
        $spreadsheet = new Spreadsheet();

        // =====================================
        // SHEET 1 - CUSTOMER
        // =====================================
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Rekap Customer');

        $sheet1->setCellValue('A1', 'Laporan Invoice per Customer - ' . $tahun);
        $sheet1->mergeCells('A1:C1');

        $sheet1->setCellValue('A3', 'Customer');
        $sheet1->setCellValue('B3', 'Jumlah Invoice');
        $sheet1->setCellValue('C3', 'Total');

        $row = 4;

        foreach ($customer as $c) {
            $sheet1->setCellValue('A' . $row, $c['nama_customer']);
            $sheet1->setCellValue('B' . $row, $c['jumlah_invoice']);
            $sheet1->setCellValue('C' . $row, $c['total']);
            $row++;
        }

        // STYLE HEADER
        $sheet1->getStyle('A3:C3')->getFont()->setBold(true);
        $sheet1->getStyle('A3:C' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // FORMAT CURRENCY
        $sheet1->getStyle('C4:C' . ($row - 1))
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        // AUTO WIDTH
        foreach (range('A', 'C') as $col) {
            $sheet1->getColumnDimension($col)->setAutoSize(true);
        }

        // =====================================
        // SHEET 2 - BULANAN
        // =====================================
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Rekap Bulanan');

        $sheet2->setCellValue('A1', 'Rekap Bulanan - ' . $tahun);
        $sheet2->mergeCells('A1:C1');

        $sheet2->setCellValue('A3', 'Bulan');
        $sheet2->setCellValue('B3', 'Jumlah Invoice');
        $sheet2->setCellValue('C3', 'Total');

        $bulanNama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $row = 4;

        foreach ($bulanan as $i => $b) {
            $sheet2->setCellValue('A' . $row, $bulanNama[$i - 1]);
            $sheet2->setCellValue('B' . $row, $b['jumlah_invoice']);
            $sheet2->setCellValue('C' . $row, $b['total']);
            $row++;
        }

        // STYLE
        $sheet2->getStyle('A3:C3')->getFont()->setBold(true);
        $sheet2->getStyle('A3:C' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $sheet2->getStyle('C4:C' . ($row - 1))
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        foreach (range('A', 'C') as $col) {
            $sheet2->getColumnDimension($col)->setAutoSize(true);
        }

        // =========================
        // DOWNLOAD
        // =========================
        $writer = new Xlsx($spreadsheet);

        $filename = 'Report-Invoice-' . $tahun . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
