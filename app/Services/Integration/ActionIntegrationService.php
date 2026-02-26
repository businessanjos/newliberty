<?php

namespace App\Services\Integration;

use App\Enums\AppointmentModality;
use Carbon\Carbon;
use App\Enums\KanbanListStatus;
use App\Models\EstablishmentAgAppointment;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use App\Traits\ClinicaRyka\CRykaClient;

class ActionIntegrationService
{
    use CRykaClient;

    public function updateActionContactIntegration(Contact $contact, KanbanListStatus $status)
    {
        try {
            $endpoint = "/actions/integration";

            $contactClinicaRykaId = $contact->clinica_ryka_id;
            $action = $status->inClinicaRyka();

            $token = (new JwtIntegrationService)->generateJwtTokenIntegration($contact->company);
            $body = [
                "action" => $action,
                "customerId" => $contactClinicaRykaId,
                "strategyId" => config('clinicaryka.strategy'),
                "clinicId" => $contact->company->clinic_id_clinica_ryka,
                "userId" => $contact->company->user_id_clinica_ryka
            ];

            $response = $this->makeRequestCRyka($token, "POST", $endpoint, $body);

            if($response->successful())
            {
                Log::channel('integration-clinica-ryka')->info("Contato $contact->id ($contactClinicaRykaId) movido para $action no Clinica Ryka!");
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao mover contato $contact->id ($contactClinicaRykaId) com a action $action no Clinica Ryka! ". $th->getMessage());
        }
    }

    public function updateActionContactIntegrationSchedule(Contact $contact, KanbanListStatus $status, $completeDate, $contactFullName = null, $schedulingDuration, $modality, EstablishmentAgAppointment $appointment)
    {
        try {
            $endpoint = "/attendanceSchedule/integration/createWithAction";

            $contactClinicaRykaId = $contact->clinica_ryka_id;
            $action = $status->inClinicaRyka();

            $carbon = Carbon::parse($completeDate);
            $date = $carbon->format('Y-m-d');
            $startTime = $carbon->format('H:i');

            $endCarbon = $carbon->copy()->addMinutes($schedulingDuration);
            $endTime = $endCarbon->format('H:i');

            $isOnline = $modality == 'Presencial' ? false : true;

            $token = (new JwtIntegrationService)->generateJwtTokenIntegration($contact->company);
            $body = [
                "action" => $action,
                "customerId" => $contactClinicaRykaId,
                "strategyId" => config('clinicaryka.strategy'),
                "startTime" => $startTime,
                "endTime" => $endTime,
                "date" => $date,
                "clinicId" => $contact->company->clinic_id_clinica_ryka,
                "userId" => $contact->company->user_id_clinica_ryka,
                "customerFullName" => $contactFullName,
                "isOnline" => $isOnline
            ];

            $response = $this->makeRequestCRyka($token, "POST", $endpoint, $body);

            if($response->successful())
            {
                $appointment->update([
                    "schedule_clinica_ryka_id" => $response['data']['attendanceScheduleCreated']['id']
                ]);
                Log::channel('integration-clinica-ryka')->info("Contato $contact->id ($contactClinicaRykaId) movido para $action no Clinica Ryka e atendimento gerado com sucesso!");
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao mover contato $contact->id ($contactClinicaRykaId) com a action $action, e ao gerar atendimento no Clinica Ryka! ". $th->getMessage());
        }
    }

    public function deleteScheduleIntegration(Contact $contact, $idsToDeleteInIntegration)
    {
        try {
            $endpoint = "/attendanceSchedule/integration/delete";

            $token = (new JwtIntegrationService)->generateJwtTokenIntegration($contact->company);

            $body = [
                "ids" => $idsToDeleteInIntegration
            ];

            $response = $this->makeRequestCRyka($token, "DELETE", $endpoint, $body);

            if($response->successful())
            {
                Log::channel('integration-clinica-ryka')->info("Atendimentos deletados com sucesso na integração com o Clinica Ryka!");
                return $response->json();
            }
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao deletar atendimentos no Clinica Ryka! ". $th->getMessage());
        }
    }
}
