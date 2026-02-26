<?php
// filepath: /home/applicativa/Documentos/Projetos/talkia/app/Services/ReminderService.php

namespace App\Services\Reminder;

use App\Models\Reminder;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Company;

class ReminderService
{
    /**
     * Cria um novo lembrete
     */
    public function createReminder($reminderData)
    {
        $company = Company::find(session('company_id'));
        try {

            // Cria o lembrete
            $reminder = Reminder::create([
                'user_id' => auth()->user()->id,
                'company_id' => $company->id,
                'description' => $reminderData['description'],
                'status' => true,
                'template_evo_id' => $reminderData['template_evo_id'] ?? null,
                'template_meta_id' => $reminderData['template_meta_id'] ?? null,
                'hours_before' => $reminderData['hours_before'] ?? 0,
                'days_before' => $reminderData['days_before'] ?? 0,
            ]);


            return $reminder;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateReminder($reminderData, Reminder $reminder)
    {
        $company = Company::find(session('company_id'));

        try {
            $reminder->update([
                'description' => $reminderData['description'],
                'status' => true,
                'template_evo_id' => $reminderData['template_evo_id'] ?? null,
                'template_meta_id' => $reminderData['template_meta_id'] ?? null,
                'hours_before' => $reminderData['hours_before'] ?? 0,
                'days_before' => $reminderData['days_before'] ?? 0,
                'company_id' => $company->id,
            ]);
            return $reminder;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function deleteReminder($reminderId)
    {
        $reminder = Reminder::findOrFail($reminderId);
        if ($reminder->company_id == session('company_id')) {
            $reminder->delete();
        }
        return $reminderId;
    }
}
