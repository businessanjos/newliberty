<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index()
    {
        $company = Auth()->user()->company;
        $totalComissoes = $company->getTotalReferralCommissions();
        $totalComissoesPendentes = $company->getTotalReferralCommissions('pending');
        $comissoesPorCliente = $company->getReferralCommissionsPerClient();
    
        return view('referrals.index', compact('totalComissoes', 'comissoesPorCliente', 'totalComissoesPendentes'));
    }
}