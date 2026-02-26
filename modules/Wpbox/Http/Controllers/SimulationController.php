<?php

namespace Modules\Wpbox\Http\Controllers;

// OPEN HELPER, COMPANY, NICHE
use App\Helpers\OpenAiHelper;
use App\Models\Company;

// REQUEST, RESPONSE, CONTROLLER
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;


// OTIMIZAÇÃO CACHE LARAVEL
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

// PROCESSO DE ENVIO DE MENSAGENS

use App\Models\AggregatedMessageUser;
use App\Services\MCP\MCPClient;
use App\Services\OpenAI\ThreadService;
use App\Services\OpenAI\AssistantService;
use App\Services\OpenAI\RunService;
// // Service Open AI
use App\Services\OpenAI\ResponseService;
// // COMPANY + ESTABELECIMENTO
// use App\Models\Establishment;


// MODEL DE CONTATOS
use Modules\Contacts\Models\Contact;

class SimulationController extends Controller
{

    private $threadService, $openAI, $assistantService, $runService, $responseService, $mcpClient;



    public function __construct()
    {
        $this->threadService = new ThreadService();
        $this->assistantService = new AssistantService();
        $this->openAI = new OpenAiHelper();
        $this->runService = new RunService();
        $this->responseService = new ResponseService();
        $this->mcpClient = new MCPClient();

    }
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */

     public function index(): View|string
    {
        $minutes = 30; // ou o valor de tempo desejado
        $company = Company::find(session('company_id'));

        if(is_null($company->openai_assistant_id)){
            return redirect()->route('ia.index');
        }


        return Cache::remember('simulation.index', $minutes, function () use ($company) {
            return view('simulation.index', compact('company'))->render();
        });

        // return view('simulation.index', compact('company'));
    }
    public function runTools(Request $request){
        $thread_id = $request->input('thread_id');
        $run_id = $request->input('run_id');

        $run = $this->runService->getRun($thread_id,$run_id);
        $company = Company::find(session('company_id'));
        $contact = Contact::where('company_id',$company->id)->get()[0];

        if($run['status'] == "requires_action"){
            $runResponse = $run['required_action']['submit_tool_outputs']['tool_calls'];
            return $this->mcpClient->processRunActions($runResponse,$thread_id, $run_id, $contact);
            // GetRunResponse::dispatch($contact, $this->aggMsg)->delay(now()->addSeconds(15));
            // $this->aggMsg->update(['tries' => 0]);
        }
    }

    public function getContact()
    {
        $company = Company::find(session('company_id'));
        $name = 'Simulador';
        $phone = '5543000000000';

        $responseContact = Contact::where('company_id',$company->id)->get();

        if(count($responseContact) == 0) {

            Contact::create([
                'name' => $name,
                'phone' =>  $phone,
                'avatar' => '',
                'company_id' => $company->id,
                'has_chat' => true,
                'created_at' => now(),
                'updated_at' => now(),
                'last_support_reply_at' => null,
                'last_reply_at' => now(),
                "last_message" => "",
                "is_last_message_by_contact" => true,
            ]);

            return response()->json(['contacts'=>Contact::where('company_id',$company->id)->get()]);
        } else {
            return response()->json(['contacts'=>Contact::where('company_id',$company->id)->get()]);
        }
        // return response()->json(['status'=>'success','contacts'=>Contact::where('company_id',$company->id)->get()]);
    }

    public function retrieveRun(Request $request)
    {
        $thread_id = $request->input('thread_id');
        $run_id = $request->input('run_id');
        $response = $this->runService->getRun($thread_id,$run_id);
        return $response;
    }
    public function listMessages(Request $request){

        $company = Company::find(session('company_id'));
        $thread_id = $request->input('thread_id');

        // Lista todas as mensagens da thread
        $response = $this->threadService->listOnlyThreadMessages($company, $thread_id);
        return $response;
    }

    public function createRun(Request $request)
    {

        $thread_id = $request->input('thread_id');
        $assistent_id = $request->input('assistent_id');
        $params = ['assistant_id' => $assistent_id];

        return $this->runService->createRun($thread_id,$params);
    }

    public function createMessage(Request $request)
    {
        $company = Company::find(session('company_id'));
        $thread_id = $request->input('thread_id');
        $message = $request->input('message');
        $role = $request->input('role');

        $response = $this->threadService->addMsgToThread($company, $thread_id, $message, $role);

        return $response;

    }
    public function createThread(Request $request)
    {
        $company = Company::find(session('company_id'));
        // $input = $request->all();
        $message = $request->input('message');
        $thread = $this->threadService->createThread($company);
        return $thread;
    }
    public function validateThread(Request $request)
    {
        $company = Company::find(session('company_id'));
        $thread_id = $request->input('thread_id');
        $result = $this->threadService->validateThread($company,$thread_id);
        return $result;
    }

    public function createAssistent()
    {
        $company = Company::find(session('company_id'));
        $instructions = $company->getPromptAttribute();
        $response = $this->assistantService->createCompanyAssistant($company, $instructions);
        return $response;
        // return $this->openAI->createAssistantWithoutFiles($company);
    }

    public function sliceResponse(Request $request)
    {

       $message = $request->input('message');
       $instructions = "## OBJETIVO
                        Seu objetivo é apenas dividir uma mensagem grande em mensagens menores, como uma pessoa dividiria um texto grande ao mandar mensagens no whatsapp

                        ## COMPORTAMENTO
                        Não responda as mensagens
                        Mantenha o conteúdo total e original da mensagem
                        Divida a mensagem fornecida em mensagens menores
                        Comece todas as mensagens com letra maiúsucula
                        Não termine mensagens com \",\" coloque um ponto no lugar

                        ## NÃO ESQUEÇA
                        As mensagens menores tem que ser fiéis ao conteúdo total e original da mensagem sem perder nem acrescentar nada";

        $response = $this->responseService->createResponse($instructions, $message);
        return $response;
    }
    public function editMessage(Request $request)
    {
        $company = Company::find(session('company_id'));
        $thread_id = $request->input('thread_id');
        $message_id = $request->input('role');
        $content = $request->input('content');

        $response = $this->threadService->editMessage($company, $thread_id, $message_id, $content);
        return $response;

    }


}
