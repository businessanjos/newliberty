<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TemplateType;
use App\Models\Contact;
use App\Models\TemplatesEvo;
use app\Models\TemplatesMeta;
use App\Models\Company;
use App\Models\Reminder;
use App\Services\Reminder\ReminderService;
use App\Enums\TemplateTypesEnum;
use App\Http\Requests\ReminderRequest;
use Spatie\Permission\Traits\HasRoles;

class ReminderController extends Controller
{
    public function __construct(protected ReminderService $reminderService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {

            return view('reminder.index');
        }else {
            $this->adminOnly();
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {

            return view('reminder.create');
        }else {

            $this->adminOnly();
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReminderRequest $request)
    {
        try {
            $data = $request->all();
            $this->reminderService->createReminder($data);
            return view('reminder.index')->with('success', 'Lembrete cadastrado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->route('reminders.create')->with('error', 'Houve um erro ao cadastrar o seu lembrete!');
        }
    }




    /**
     * Display the specified x.
     */
    public function show(string $id)
    {
        // no use
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reminder $reminder)
    {
        return view('reminder.edit', [
            'reminder' => $reminder,
            'types' => $reminder->templatesMeta ? $reminder->templatesMeta->template_types_id : $reminder->templatesEvo->template_types_id,
            'channel' => $reminder->templatesMeta ? 'meta' : 'web',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reminder $reminder)
    {
        if ($reminder->company_id != session('company_id')) {
            return redirect()->back();
        }
        try {
            $reminderId = $this->reminderService->updateReminder($request->all(), $reminder);
            return redirect()->route('reminders.index', $reminder->id)->with('success', 'Reminder ' . $reminderId . ' editado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->route('reminders.index', $reminder->id)->with('error', 'Houve um erro ao editar o Lemberete ' . $reminder->id);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($reminderId)
    {
        try {
            $reminderId = $this->reminderService->deleteReminder($reminderId);
            return redirect()->route('reminders.index', $reminderId)->with('success', 'Lembrete ' . $reminderId . ' deletado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->route('reminders.index', $reminderId)->with('error', 'Houve um erro ao deletar o lembrete ' . $reminderId);
        }
    }
}
