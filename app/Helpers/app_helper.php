<?php

function company_id()
{
    return session('company_id');
}

if (!function_exists('company')) {
    function company()
    {
        static $company;

        if (!$company && session('company_id')) {
            $companyModel = new \App\Models\CompanyModel();
            $company = $companyModel->find(session('company_id'));
        }

        return $company;
    }
}

if (!function_exists('company_initial')) {
    function company_initial($name)
    {
        if (!$name) return 'A';

        // Kata yang diabaikan
        $remove = ['PT', 'CV', 'TBK', 'PERSERO'];

        $words = explode(' ', strtoupper($name));

        $filtered = array_filter($words, function ($word) use ($remove) {
            return !in_array($word, $remove);
        });

        $initial = '';
        foreach ($filtered as $word) {
            $initial .= substr($word, 0, 1);
        }

        return $initial ?: 'A';
    }
}
