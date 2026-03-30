<?php

namespace App\Controllers;

use App\Models\InvoiceModel;
use App\Models\InvoiceDetailModel;
use App\Models\CustomerModel;
use App\Models\JasaModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Invoice extends BaseController
{
    protected $invoiceModel;
    protected $detailModel;
    protected $customerModel;
    protected $jasaModel;
    protected $db;

    public function __construct()
    {
        $this->invoiceModel  = new InvoiceModel();
        $this->detailModel   = new InvoiceDetailModel();
        $this->customerModel = new CustomerModel();
        $this->jasaModel     = new JasaModel();
        $this->db            = \Config\Database::connect();
    }

    // =========================
    // LIST INVOICE
    // =========================
    public function index()
    {
        $companyId = session('company_id');

        $data = [
            'title' => 'Invoice',
            'invoice' => $this->invoiceModel
                ->select('invoice.*, customer.nama_customer')
                ->join('customer', 'customer.id_customer = invoice.id_customer')
                ->where('invoice.company_id', $companyId)
                ->orderBy('invoice.id_invoice', 'DESC')
                ->findAll()
        ];

        return view('invoice/index', $data);
    }

    // =========================
    // FORM CREATE
    // =========================
    public function create()
    {
        $companyId = session('company_id');

        $data = [
            'title' => 'Buat Invoice',
            'customer' => $this->customerModel
                ->where('company_id', $companyId)
                ->findAll(),
            'jasa' => $this->jasaModel
                ->where('company_id', $companyId)
                ->findAll()
        ];

        return view('invoice/create', $data);
    }

    // =========================
    // STORE INVOICE
    // =========================
    public function store()
    {
        $companyId  = session('company_id');
        $customerId = (int) $this->request->getPost('id_customer');

        if ($customerId <= 0) {
            return redirect()->back()->with('error', 'Customer wajib dipilih');
        }

        $jasa = $this->request->getPost('id_jasa');
        $qty  = $this->request->getPost('qty');

        if (!$jasa || count($jasa) == 0) {
            return redirect()->back()->with('error', 'Minimal 1 jasa harus dipilih');
        }

        $this->db->transStart();

        $nomor = $this->generateNomorInvoice($customerId);

        $invoiceId = $this->invoiceModel->insert([
            'company_id'    => $companyId,
            'id_customer'   => $customerId,
            'nomor_invoice' => $nomor,
            'tanggal'       => $this->request->getPost('tanggal'),
            'due_date'      => $this->request->getPost('due_date'),
            'total'         => 0,
            'status'        => 'UNPAID'
        ]);

        $dataDetail = [];

        foreach ($jasa as $i => $j) {

            if (!$j) continue;

            $q = isset($qty[$i]) ? (int)$qty[$i] : 1;
            if ($q <= 0) $q = 1;

            $jasaData = $this->jasaModel->find($j);

            if (!$jasaData) continue;

            $h = $jasaData['harga'];

            $subtotal = $q * $h;

            $dataDetail[] = [
                'id_invoice' => $invoiceId,
                'id_jasa'    => $j,
                'qty'        => $q,
                'harga'      => $h,
                'subtotal'   => $subtotal
            ];
        }

        if (!empty($dataDetail)) {
            $this->detailModel->insertBatch($dataDetail);
        }

        $total = array_sum(array_column($dataDetail, 'subtotal'));

        $this->invoiceModel->update($invoiceId, [
            'total' => $total
        ]);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan invoice');
        }

        return redirect()->to('/invoice')->with('success', 'Invoice berhasil dibuat');
    }

    // =========================
    // DETAIL INVOICE
    // =========================
    public function detail($id)
    {
        $companyId = session('company_id');

        $invoice = $this->invoiceModel
            ->where('id_invoice', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$invoice) {
            return redirect()->to('/invoice')->with('error', 'Data tidak ditemukan');
        }

        $detail = $this->db->table('invoice_detail d')
            ->select('d.*, j.nama_jasa')
            ->join('jasa j', 'j.id_jasa = d.id_jasa')
            ->where('d.id_invoice', $id)
            ->get()
            ->getResultArray();

        $customer = $this->customerModel
            ->where('id_customer', $invoice['id_customer'])
            ->first();

        $company = $this->db->table('company')
            ->where('id_company', $invoice['company_id'])
            ->get()
            ->getRowArray();

        // 🔥 AMBIL TEMPLATE
        $template = $company['invoice_template_view'] ?? 'default';

        return view('invoice/templates/web/' . $template, [
            'invoice'  => $invoice,
            'detail'   => $detail,
            'customer' => $customer,
            'company'  => $company
        ]);
    }

    public function pdf($id)
    {
        $companyId = session('company_id');

        $invoice = $this->invoiceModel
            ->where('id_invoice', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$invoice) {
            return redirect()->to('/invoice')->with('error', 'Data tidak ditemukan');
        }

        $detail = $this->db->table('invoice_detail d')
            ->select('d.*, j.nama_jasa')
            ->join('jasa j', 'j.id_jasa = d.id_jasa')
            ->where('d.id_invoice', $id)
            ->get()
            ->getResultArray();

        $customer = $this->customerModel
            ->where('id_customer', $invoice['id_customer'])
            ->first();

        $company = $this->db->table('company')
            ->where('id_company', $invoice['company_id'])
            ->get()
            ->getRowArray();

        $template = $company['invoice_template_pdf'] ?? 'default';

        $html = view('invoice/templates/pdf/' . $template, [
            'invoice'  => $invoice,
            'detail'   => $detail,
            'customer' => $customer,
            'company'  => $company
        ]);

        // 🔥 DOMPDF OPTIONS
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', FCPATH);

        $dompdf = new Dompdf($options);

        ob_clean(); // penting
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 🔥 PILIH OUTPUT
        $safeNomor = str_replace('/', '-', $invoice['nomor_invoice']);

        $output = $dompdf->output();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="Invoice-' . $safeNomor . '.pdf"')
            ->setBody($output);
    }

    // =========================
    // GENERATE NOMOR INVOICE
    // =========================
    private function generateNomorInvoice($customerId)
    {
        $bulanRomawi = [
            1 => 'I',
            'II',
            'III',
            'IV',
            'V',
            'VI',
            'VII',
            'VIII',
            'IX',
            'X',
            'XI',
            'XII'
        ];

        $bulan = date('n');
        $tahun = date('y');

        $companyId = session('company_id');

        // 🔥 AMBIL DATA COMPANY (BUKAN CUSTOMER)
        $company = $this->db->table('company')
            ->where('id_company', $companyId)
            ->get()
            ->getRowArray();

        if (!$company) {
            throw new \Exception('Company tidak ditemukan');
        }

        // =========================
        // 🔥 AMBIL HURUF DEPAN COMPANY
        // =========================
        $nama = strtoupper($company['nama_company']);

        $ignore = ['PT', 'CV', 'UD', 'TBK', 'PD', 'KOPERASI'];

        $words = explode(' ', $nama);

        $kode = '';

        foreach ($words as $w) {
            $w = trim($w);

            if ($w == '' || in_array($w, $ignore)) {
                continue;
            }

            $kode .= substr($w, 0, 1);
        }

        if ($kode == '') {
            $kode = 'INV';
        }

        // =========================
        // NOMOR URUT (TETAP PER CUSTOMER)
        // =========================
        $customer = $this->customerModel
            ->where('id_customer', $customerId)
            ->first();

        $lastNumber = (int) ($customer['last_number'] ?? 0);
        $nextNumber = $lastNumber + 1;

        $no = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // =========================
        // FORMAT FINAL
        // =========================
        $nomor = $no . '/INV/' . $kode . '/' . $bulanRomawi[$bulan] . '/' . $tahun;

        // update counter customer
        $this->customerModel->update($customerId, [
            'last_number' => $nextNumber
        ]);

        return $nomor;
    }

    public function rekapBulananTahunan()
    {
        $companyId = session('company_id');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // =========================
        // DATA BULANAN
        // =========================
        $rows = $this->invoiceModel
            ->select('
            MONTH(invoice.tanggal) as bulan,
            customer.id_customer,
            customer.nama_customer,
            COUNT(invoice.id_invoice) as jumlah_invoice,
            SUM(invoice.total) as total_invoice
        ')
            ->join('customer', 'customer.id_customer = invoice.id_customer')
            ->where('invoice.company_id', $companyId)
            ->where('YEAR(invoice.tanggal)', $tahun)
            ->groupBy('MONTH(invoice.tanggal), invoice.id_customer')
            ->orderBy('MONTH(invoice.tanggal)', 'ASC')
            ->findAll();

        // =========================
        // 🔥 SUMMARY PER CUSTOMER (TAHUNAN)
        // =========================
        $summaryCustomer = $this->invoiceModel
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
        // SUSUN BULAN
        // =========================
        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[$i] = [
                'customers' => [],
                'total_bulan' => 0
            ];
        }

        $grandTotal = 0;

        foreach ($rows as $row) {
            $bulan = (int)$row['bulan'];

            $result[$bulan]['customers'][] = $row;
            $result[$bulan]['total_bulan'] += $row['total_invoice'];
            $grandTotal += $row['total_invoice'];
        }

        return view('invoice/rekap', [
            'title' => 'Rekap Invoice',
            'data' => $result,
            'tahun' => $tahun,
            'grandTotal' => $grandTotal,
            'summaryCustomer' => $summaryCustomer // 🔥 kirim ke view
        ]);
    }
}
