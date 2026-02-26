<?php

namespace App\Http\Controllers;

use App\Services\Pipedrive\PipedriveService;
use Illuminate\Http\Request;

class PipedriveController extends Controller
{
    protected $pipedrive;

    public function __construct(PipedriveService $pipedrive)
    {
        $this->pipedrive = $pipedrive;
    }

    // Listar negócios
    public function index()
    {
        return response()->json($this->pipedrive->getDeals());
    }

    // Criar negócio (exemplo)
    public function store()
    {
        $deal = $this->pipedrive->createDeal([
            'title' => 'Teste 2',
            'value' => 1000,
            'currency' => 'BRL',
        ]);

        return response()->json($deal);
    }

    // Criar lead (exemplo)
    public function createLead()
    {
        // Primeiro cria a person
        $person = $this->pipedrive->createPerson([
            'name' => 'Teste Lead',
            'email' => 'lead@teste.com',
            'phone' => '11999999999',
        ]);

        // cria o lead, vinculando a essa pessoa
        $lead = $this->pipedrive->createLead([
            'title' => 'Lead Teste',
            'person_id' => $person['data']['id'], // pega o ID da person criada
            'value' => [
                'amount' => 1000,
                'currency' => 'BRL'
            ]
        ]);

        return response()->json($lead);
    }

    // Busca Persons 
    public function getPersons()
    {
        return response()->json($this->pipedrive->getPersons());
    }

    // Criar webhook para deals adicionados
    public function createWebhook()
    {
        $url = route('pipedrive.webhook'); 
        $webhook = $this->pipedrive->createWebhook('added', 'deal', $url);

        return response()->json($webhook);
    }

    // Callback do Webhook
    public function webhook(Request $request)
    {
        // O Pipedrive envia JSON com os dados do evento
        $payload = $request->all();

        // Aqui você pode salvar no banco, disparar job, etc.
        \Log::info('Webhook recebido do Pipedrive:', $payload);

        return response()->json(['status' => 'ok']);
    }

    public function connection()
    {
        return view('pipedrive.connection');
    }
}