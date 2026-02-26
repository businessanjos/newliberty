<?php

namespace App\Http\Controllers;

use App\Models\Establishment;

class EstablishmentController extends Controller
{
    public function create()
    {
        return view('establishment.create');
    }

    public function edit($id)
    {
        return view('establishment.edit', ['establishment_id' => $id]);
    }

    public function index()
    {
        $allEstablishments = Establishment::with('agenda')->where('company_id', session('company_id'))->get();
        $agendas = Establishment::whereHas('agenda')->where('company_id', session('company_id'))->get();
        return view('establishment.index', ['allEstablishments' => $allEstablishments, 'numAgendas' => sizeof($agendas)]);
    }
}
