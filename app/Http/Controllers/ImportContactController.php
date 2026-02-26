<?php

namespace App\Http\Controllers;

use App\Exports\ContactExempleExport;
use App\Exports\ContactsExport;
use App\Imports\ContactImport;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ImportContactController extends Controller
{
    public function index()
    {
        $tags = Tag::where('company_id', session('company_id'))->get();
        $users = User::where('company_id', session('company_id'))->get();

        return view('imports.index', compact('tags', 'users'));
    }
    public function importContact(Request $request) 
    {   
        $request->validate([
            'importar' => 'required',
            'is_oficial' => 'required',
        ],
        [
            'importar.required' => 'O arquivo de importação é obrigatório.',
            'is_oficial.required' => 'O canal é obrigatório.',
        ]);

        DB::beginTransaction();
        $companyId = session('company_id');
        $import = new ContactImport($request->input('tag_id', []), $companyId, $request->input('is_oficial'), $request->input('attendant_id'));

        Excel::import($import, $request->file('importar'));

        $failures = $import->getFailures();

        if (!empty($failures)) {
            DB::rollBack();
            return redirect()->back()->withErrors(collect($failures)->map(function ($failure) {
                return "Erro na linha {$failure->row()}: " . implode(', ', $failure->errors());
            }));
        }
        DB::commit();
        return redirect()->back()->with('success', 'Planilha importada com sucesso!');
    }

     public function downloadExample() // esse é um exemplo da tabela de importação
    {
        $filename = 'liberty_contacts.xlsx';

        return Excel::download(new ContactExempleExport, $filename);
    }

    public function exportByChannel(Request $request)
    {
        $is_oficial = $request->input('is_oficial');
        return Excel::download(new ContactsExport( $request->input('tag_id', []),$is_oficial, session('company_id')), 'liberty_contacts.xlsx');
    }

}
