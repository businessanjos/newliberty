<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\KanbanTask;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use App\Enums\KanbanListStatus;
use App\Models\KanbanList;
use App\Services\KanbanHistory\KanbanHistoryService;

class IntegrationController extends Controller
{
    private $clinica_ryka_front_url;

    public function __construct()
    {
        $this->clinica_ryka_front_url = config('clinicaryka.front_url');
    }

    public function index()
    {
        if(!auth()->user()->hasRole('owner') && !auth()->user()->hasRole('admin')) {
            return redirect()->back();
        }

        $company = Company::find(session('company_id'));
        $clinicaRykaUrl = "$this->clinica_ryka_front_url/";

        return view('integration.integration', [
            'company' => $company,
            'clinicaRykaUrl' => $clinicaRykaUrl
        ]);
    }

    public function syncClinicaRyka(Request $request) {
        try {
            $company = Company::find($request->company_id);
            $jwt = JWTAuth::fromUser($company);
            $query = http_build_query([
                "token" => $jwt
            ]);

            Log::channel('integration-clinica-ryka')->info("Company $company->name (id: $company->id) gerou token e redirecionado para o Clinica Ryka");

            return redirect()->away("$this->clinica_ryka_front_url/auth/integration?" . $query);
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro na Company $company->name (id: $company->id) ao gerar token e redirecionar para o Clinica Ryka");
        }
    }

    public function responseSyncClinicaRyka(Request $request) {
        try {
            $payload = $request->get('decoded_jwt');
            $company = Company::find($payload['sub']);

            if($payload['successSync'] == true) {
                $company->update([
                    'integration_clinica_ryka' => true,
                    'clinic_id_clinica_ryka' => $payload['clinicId'],
                    'user_id_clinica_ryka' => $payload['userId']
                ]);

                Log::channel('integration-clinica-ryka')->info("Company $company->name (id: $company->id) integrada com sucesso com a clinica: $company->clinic_id_clinica_ryka");

                return redirect()->route('integration.index');
            }
        } catch (\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro na response da integração da company");
        }
    }

    public function disconnectClinicaRyka(Request $request) {
        try {
            $company = Company::find(session('company_id'));

            $jwt = JWTAuth::claims([
                'clinicId' => $company->clinic_id_clinica_ryka,
            ])->fromUser($company);

            $query = http_build_query([
                "token" => $jwt
            ]);

            Log::channel('integration-clinica-ryka')->info("Company $company->name (id: $company->id) gerou token para disconectar a integração e foi redirecionado para o Clinica Ryka");

            return redirect()->away("$this->clinica_ryka_front_url/auth/disconnect-integration?" . $query);
        } catch (\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro na Company $company->name (id: $company->id) ao gerar token para disconectar e redirecionar para o Clinica Ryka");
        }
    }

    public function responseDisconnectClinicaRyka(Request $request) {
        try {
            $payload = $request->get('decoded_jwt');
            $company = Company::find($payload['sub']);
            $clinicId = $payload['clinicId'];

            if($payload['successDisconnect'] == true) {
                $company->update([
                    'integration_clinica_ryka' => false,
                    'clinic_id_clinica_ryka' => null,
                    'user_id_clinica_ryka' => null
                ]);

                Log::channel('integration-clinica-ryka')->info("Company $company->name (id: $company->id) desconectada com sucesso com a clinica: $clinicId");

                return redirect()->route('integration.index');
            }
        } catch (\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro na response do desconexão da company");
        }
    }

    public function moveKanbanIntegration(Request $request) {
        try {
            $contact = Contact::where('clinica_ryka_id', $request->customerId)->first();
            $kanbanTask = KanbanTask::where('contact_id', $contact->id)->first();

            if($kanbanTask) {
                // Cria o histórico do kanban
                try {
                    $previousColumn = KanbanList::find($kanbanTask->id);
                    $nextColumn = KanbanList::find(6); // ID da coluna de venda do kanban

                    (new KanbanHistoryService)->createHistory(
                        $contact->id, $contact->company_id, $previousColumn, $nextColumn
                    );
                } catch (\Throwable $th) {
                    Log::channel('kanban-history')->warning('Erro ao criar historico do kanban para venda: ' . $contact->company_id . ' -> erro ' . $th->getMessage());
                }

                $kanbanTask->update([
                    'list_id' => $request->action
                ]);

                $response = [
                    'contact' => $contact->id,
                    'contact_id_clinica_ryka' => $contact->clinica_ryka_id,
                    'kanban_task' => $kanbanTask->id
                ];

                Log::channel('integration-clinica-ryka')->info("Contato $contact->name ($contact->id) movido para vendas pela integração!");

                return $response;
            }

            return;
        } catch (\Throwable $th) {
            Log::channel('integration-clinica-ryka')->info("Erro ao mover contato $contact->name ($contact->id) para vendas pela integração: " . $th->getMessage());
        }
    }
}
