<?php

namespace App\Http\Controllers;

use App\Models\UploadMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('companies.media.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.media.createoredit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required_without:media|max:1000',
            'media' => 'required_without:type|file|max:15360'
        ], [
            'description.required_without' => 'Descrição é obrigatória se o arquivo não for informado',
            'media.required_without' => 'O arquivo é obrigatório se descrição não for informada',
            'media.max' => 'O arquivo deve ter no máximo 30MB',
            'description.max' => 'A descrição deve ter no.maxcdn 1000 caracteres'
        ]);

        $companyId = session('company_id');

        if ($request->hasFile('media')) {
            $file = $request->file('media');

            // Captura nome e extensão do arquivo
            $originalName = $file->getClientOriginalName();
            $filename = pathinfo($originalName, PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $name = $filename . '.' . $extension;

            if (config('settings.use_s3_as_storage', false)) {
                // Salvar no S3 sem usar ACL
                try {
                    // Salva sem definir 'visibility' ou 'ACL'
                    $path = $file->storeAs('uploads/companies/' . $companyId . '/medias', $name, [
                        'disk' => 's3',
                        'visibility' => null
                    ]);

                    $url = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(15));
                } catch (\Exception $e) {

                    return response()->json(['error' => 'Erro ao salvar no S3: ' . $e->getMessage()], 500);
                }
            } else {
                // Salvar localmente
                $file->storeAs('public/archives/medias', $name);

                return response()->json([
                    'url' => asset('storage/archives/medias/' . $name)
                ]);
            }
        }

        UploadMedia::create([
            'description' => strip_tags($request->description),
            'image_name' => $name ?? '',
            'type' => $request->type,
            'media' => isset($path) ? $path : '',
            'company_id' => $companyId
        ]);

        return redirect()->route('follow-up-rule.create', [
            'tab' => 'medias'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $media = UploadMedia::find($id);
        return view('companies.media.createoredit', compact('media'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $media = UploadMedia::findOrFail($id);

        $rules = [
            'description' => 'required_without:media',
            'media' => 'required_without:type|file|max:102400'
        ];

        // Só exige o campo "media" se ainda não houver arquivo associado e texto
        if (!$media->media && !$media->description) {
            $rules['media'] = 'required|file|max:102400';
        }

        $request->validate($rules, [
            'description.required_without' => 'Descrição é obrigatória se o arquivo não for informado',
            'media.required_without' => 'O arquivo é obrigatório se descrição não for informada',
        ]);

        $companyId = session('company_id');

        // Se o usuário enviou um novo arquivo
        if ($request->hasFile('media')) {
            $file = $request->file('media');

            // Captura nome e extensão do arquivo
            $originalName = $file->getClientOriginalName();
            $filename = pathinfo($originalName, PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $name = $filename . '.' . $extension;

            if (config('settings.use_s3_as_storage', false)) {
                try {
                    // Se existir um arquivo antigo, deleta do S3
                    if ($media->media) {
                        Storage::disk('s3')->delete($media->media);
                    }

                    // Salva o novo arquivo no S3
                    $path = $file->storeAs('uploads/companies/' . $companyId . '/medias', $name, [
                        'disk' => 's3',
                        'visibility' => null
                    ]);

                    $media->media = $path;
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Erro ao atualizar no S3: ' . $e->getMessage()], 500);
                }
            } else {
                // Se existir um arquivo antigo, deleta localmente
                if ($media->media) {
                    Storage::delete('public/archives/medias/' . basename($media->media));
                }

                // Salva o novo arquivo localmente
                $file->storeAs('public/archives/medias', $name);
                $media->media = 'storage/archives/medias/' . $name;
            }
        }

        $media->description = $request->description;
        $media->type = $request->type;
        $media->save();

        return redirect()->route('follow-up-rule.create', [
            'tab' => 'medias'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Utiliazando pelo livewire
    }
}
