<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\JasaModel;
use App\Models\InvoiceModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $companyId = session('company_id');

        $customerModel = new CustomerModel();
        $jasaModel     = new JasaModel();
        $invoiceModel  = new InvoiceModel();

        $bulan = date('m');
        $tahun = date('Y');

        // =========================
        // TOTAL DATA
        // =========================
        $totalCustomer = $customerModel
            ->where('company_id', $companyId)
            ->countAllResults();

        $totalJasa = $jasaModel
            ->where('company_id', $companyId)
            ->countAllResults();

        $totalInvoice = $invoiceModel
            ->where('company_id', $companyId)
            ->countAllResults();

        $totalRevenue = $invoiceModel
            ->select('COALESCE(SUM(total),0) as total')
            ->where('company_id', $companyId)
            ->first()['total'];

        // =========================
        // BULAN INI
        // =========================
        $invoiceBulanIni = $invoiceModel
            ->where('company_id', $companyId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->countAllResults();

        $revenueBulanIni = $invoiceModel
            ->select('COALESCE(SUM(total),0) as total')
            ->where('company_id', $companyId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->first()['total'];

        // =========================
        // TOP CUSTOMER
        // =========================
        $topCustomer = $invoiceModel
            ->select('customer.nama_customer, COALESCE(SUM(invoice.total),0) as total')
            ->join('customer', 'customer.id_customer = invoice.id_customer')
            ->where('invoice.company_id', $companyId)
            ->groupBy('invoice.id_customer')
            ->orderBy('total', 'DESC')
            ->limit(3)
            ->findAll();

        // =========================
        // RECENT INVOICE
        // =========================
        $recentInvoices = $invoiceModel
            ->select('invoice.*, customer.nama_customer')
            ->join('customer', 'customer.id_customer = invoice.id_customer')
            ->where('invoice.company_id', $companyId)
            ->orderBy('invoice.id_invoice', 'DESC')
            ->limit(5)
            ->findAll();

        // =========================
        // CHART DATA
        // =========================
        $chartRaw = $invoiceModel
            ->select('MONTH(tanggal) as bulan, COALESCE(SUM(total),0) as total')
            ->where('company_id', $companyId)
            ->where('YEAR(tanggal)', $tahun)
            ->groupBy('MONTH(tanggal)')
            ->findAll();

        $chartData = array_fill(1, 12, 0);

        foreach ($chartRaw as $c) {
            $chartData[(int)$c['bulan']] = (int)$c['total'];
        }

        return view('dashboard/index', [
            'title' => 'Dashboard',

            'totalCustomer' => $totalCustomer,
            'totalJasa' => $totalJasa,
            'totalInvoice' => $totalInvoice,
            'totalRevenue' => $totalRevenue,

            'invoiceBulanIni' => $invoiceBulanIni,
            'revenueBulanIni' => $revenueBulanIni,

            'topCustomer' => $topCustomer,
            'recentInvoices' => $recentInvoices,

            'chartData' => array_values($chartData)
        ]);
    }
}
