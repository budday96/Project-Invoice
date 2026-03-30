<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        $companyModel = new \App\Models\CompanyModel();

        $company = $companyModel->find(company_id());

        if (!$company) {
            return redirect()->to('/dashboard')->with('error', 'Company tidak ditemukan');
        }

        return view('profile/index', [
            'company' => $company
        ]);
    }
}
