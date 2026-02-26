<?php

namespace Modules\Wpbox\Http\Controllers;

use App\Models\FollowUpRule;
use App\Http\Controllers\Controller;
use App\Http\Requests\FollowUpRuleRequest;
use App\Models\FollowUp;

class FollowUpRuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allFollowUpRules = FollowUpRule::all();
        return view('wpbox::follow-up-rule.index', ['allFollowUpRules' => $allFollowUpRules]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $followUpRule = FollowUpRule::where('company_id', auth()->user()->company_id)->first();
        return view('wpbox::follow-up-rule.create', compact('followUpRule'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FollowUpRuleRequest $request)
    {
        try {
            FollowUpRule::create([
                'hours'   => $request->hours,
                'minutes' => $request->minutes
            ]);
            return redirect()->back()->with('success', 'Follow up criado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Houve um erro ao criar o follow up.');
        }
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
    public function edit(string $id)
    {
        $followUpRule = FollowUpRule::find($id);

        if (is_null($followUpRule)) {
            return abort(404);
        }

        return view('wpbox::follow-up-rule.edit', ['followUpRule' => $followUpRule]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FollowUpRuleRequest $request, string $id)
    {
        $followUpRule = FollowUpRule::find($id);

        if (is_null($followUpRule)) {
            return abort(404);
        }

        try {
            $followUpRule->update([
                'hours'   => $request->hours,
                'minutes' => $request->minutes
            ]);
            return redirect()->back()->with('success', 'Follow up atualizado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Houve um erro ao atualizar o follow up.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
