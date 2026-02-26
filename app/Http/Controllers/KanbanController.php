<?php

namespace App\Http\Controllers;

use App\Models\Kanban;
use App\Models\KanbanList;
use App\Models\KanbanTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KanbanController extends Controller
{
    public function index()
    {
        // if (auth()->user()->hasRole('admin')) {
            $kanban = Kanban::query();

            return view('kanban.index', [
                'kanban' => $kanban->orderBy('id', 'desc')->paginate(10)]
            );
        // } else {
        //     return redirect()->route('dashboard');
        // }
    }

    public function create()
    {
        $title = 'Kanban';

        return view('kanban.create', compact('title'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        Kanban::create([
            'title' => $request->title,
            'description' => $request->description,
            //'user_id' => $request->user_id,
        ]);

        return redirect()->route('kanban.index')->withStatus(__('Quadro criado com sucesso.'));
    }

    public function edit(Kanban $kanban)
    {
        $title = $kanban->title;

        return view('kanban.edit', compact('title', 'kanban'));
    }

    public function update(Request $request, Kanban $kanban)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $kanban->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('kanban.index')->withStatus(__('Quadro alterado com sucesso.'));
    }

    public function destroy(Kanban $kanban): RedirectResponse
    {
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $lists = KanbanList::where('kanban_id', $kanban->id)->get();

        foreach($lists as $list)
        {
            KanbanTask::where('list_id', $list->id)->delete();
        }

        KanbanList::where('kanban_id', $kanban->id)->delete();
        $kanban->delete();

        return redirect()->route('kanban.index')->withStatus(__('Quadro deletado com sucesso.'));
    }
}
