<?php

namespace App\Http\Controllers;

use App\Models\AiModel;
use Illuminate\Http\Request;

class OpenAIModelController extends Controller
{

    public function index()
    {
        if (auth()->user()->hasRole('admin')) {
            return view('openai-model.index', [
                'models' => AiModel::orderBy('id', 'desc')->paginate(10)]
            );
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function create()
    {
        if (auth()->user()->hasRole('admin')) {
            return view('openai-model.create');
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function store(Request $request)
    {
        if (auth()->user()->hasRole('admin')) {
            $request->validate(['name'=> 'required', 'api_name' => 'required']);
            AiModel::create([
                'name' => $request->name,
                'api_name' => $request->api_name
            ]);
            return redirect()->route('admin.openai-model.create')->with('success', 'O modelo '.$request->name.' foi criado com sucesso');
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function edit($id)
    {
        if (auth()->user()->hasRole('admin')) {
            return view('openai-model.edit', ['model' => AiModel::find($id)]);
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasRole('admin')) {
            $request->validate(['name'=> 'required', 'api_name' => 'required']);
            AiModel::find($id)->update([
                'name' => $request->name,
                'api_name' => $request->api_name
            ]);
            return redirect()->route('admin.openai-model.edit', $id)->with('success', 'O modelo '.$request->name.' foi atualizado com sucesso');
        } else {
            return redirect()->route('dashboard');
        }
    }
}
