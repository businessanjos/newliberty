<?php

namespace App\Console\Commands;

use App\Enums\KanbanListStatus;
use App\Helpers\Date\FormatMinutesToText;
use App\Http\Controllers\TagController;
use App\Models\AggregatedMessageUser;
use App\Models\Campaign;
use App\Models\Company;
use App\Models\EstablishmentAgAppointment;
use App\Models\KanbanColumn;
use App\Models\Tag;
use App\Models\TemplatesMeta;
use App\Models\TemplateType;
use App\Models\User;
use App\Services\Campaign\CampaignService;
use App\Services\Evolution\ReceiveMessageService;
use App\Services\Evolution\SendMessageService;
use App\Services\Google\GoogleCalendarService;
use App\Services\Integration\ActionIntegrationService;
use App\Services\KanbanHistory\KanbanHistoryService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Services\MCP\Tools\GoogleAgendaTools;
use App\Services\MCP\Tools\TransferHumanTools;
use App\Services\OpenAI\ProcessMessageService;
use App\Services\OpenAI\ThreadService;
use Modules\Agents\Http\Controllers\Main;
use Modules\Contacts\Http\Controllers\Main as ControllersMain;
use App\Models\Contact as Contact;
use App\Models\Negotiation;
use App\Services\IntegrationMake\IntegrationMakeService;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Message;
use App\Services\MCP\Tools\AssignTagTools;
use App\Services\MCP\Tools\KanbanColumnTools;
use App\Services\Meta\TemplateService;
use App\Services\Pipedrive\PipedriveService;
use Illuminate\Support\Facades\DB;
use Modules\Wpbox\Http\Controllers\ChatController;
use App\Console\Commands\AgendaConfirmation;

class pimba extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pimba:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rotina para perguntar o status da conversa ao chatGPT';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $job = DB::table('jobs')->first();
        // dd(unserialize('a:10:{s:6:"_token";s:40:"Z8bSPRZ5PulDycdpewxpuOtJZlww6nPqLKYf6QdX";s:16:"applocale_change";s:2:"pt";s:9:"_previous";a:1:{s:3:"url";s:62:"http://192.168.0.219/api/wpbox/contact/10/kanban-column-status";}s:6:"_flash";a:2:{s:3:"old";a:0:{}s:3:"new";a:0:{}}s:50:"login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d";i:1;s:11:"impersonate";i:2;s:10:"company_id";i:1;s:16:"company_currency";N;s:18:"company_convertion";i:0;s:22:"PHPDEBUGBAR_STACK_DATA";a:0:{}}'));
        // dd(unserialize('O:45:\"App\\Jobs\\OpenAI\\SendContactAggMessageToThread\":5:{s:6:\"aggMsg\";O:45:\"Illuminate\\Contracts\\Database\\ModelIdentifier\":5:{s:5:\"class\";s:32:\"App\\Models\\AggregatedMessageUser\";s:2:\"id\";i:35;s:9:\"relations\";a:0:{}s:10:\"connection\";s:5:\"mysql\";s:15:\"collectionClass\";N;}s:7:\"contact\";O:45:\"Illuminate\\Contracts\\Database\\ModelIdentifier\":5:{s:5:\"class\";s:31:\"Modules\\Contacts\\Models\\Contact\";s:2:\"id\";i:26;s:9:\"relations\";a:1:{i:0;s:12:\"appointments\";}s:10:\"connection\";s:5:\"mysql\";s:15:\"collectionClass\";N;}s:10:\"processMsg\";O:41:\"App\\Services\\OpenAI\\ProcessMessageService\":1:{s:56:\"\x00App\\Services\\OpenAI\\ProcessMessageService\x00threadService\";O:33:\"App\\Services\\OpenAI\\ThreadService\":1:{s:16:\"assistantService\";O:36:\"App\\Services\\OpenAI\\AssistantService\":0:{}}}s:10:\"connection\";s:8:\"database\";s:5:\"delay\";O:25:\"Illuminate\\Support\\Carbon\":4:{s:4:\"date\";s:26:\"2025-12-03 11:26:39.894055\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:17:\"America/Sao_Paulo\";s:18:\"dumpDateProperties\";a:2:{s:4:\"date\";s:26:\"2025-12-03 11:26:39.894055\";s:8:\"timezone\";s:98:\"O:21:\"Carbon\\CarbonTimeZone\":2:{s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:17:\"America/Sao_Paulo\";}\";}}}'));
        // dd(json_decode($job->payload)->data->command);
        // $teste = '{"uuid":"f373121a-bcf7-4687-8c31-2e5216a7ee72","displayName":"App\\Jobs\\OpenAI\\SendContactAggMessageToThread","job":"Illuminate\\Queue\\CallQueuedHandler@call","maxTries":10,"maxExceptions":null,"failOnTimeout":false,"backoff":"60","timeout":null,"retryUntil":null,"data":{"commandName":"App\\Jobs\\OpenAI\\SendContactAggMessageToThread","command":"O:45:\"App\\Jobs\\OpenAI\\SendContactAggMessageToThread\":5:{s:6:\"aggMsg\";O:45:\"Illuminate\\Contracts\\Database\\ModelIdentifier\":5:{s:5:\"class\";s:32:\"App\\Models\\AggregatedMessageUser\";s:2:\"id\";i:35;s:9:\"relations\";a:0:{}s:10:\"connection\";s:5:\"mysql\";s:15:\"collectionClass\";N;}s:7:\"contact\";O:45:\"Illuminate\\Contracts\\Database\\ModelIdentifier\":5:{s:5:\"class\";s:31:\"Modules\\Contacts\\Models\\Contact\";s:2:\"id\";i:26;s:9:\"relations\";a:1:{i:0;s:12:\"appointments\";}s:10:\"connection\";s:5:\"mysql\";s:15:\"collectionClass\";N;}s:10:\"processMsg\";O:41:\"App\\Services\\OpenAI\\ProcessMessageService\":1:{s:56:\"\u0000App\\Services\\OpenAI\\ProcessMessageService\u0000threadService\";O:33:\"App\\Services\\OpenAI\\ThreadService\":1:{s:16:\"assistantService\";O:36:\"App\\Services\\OpenAI\\AssistantService\":0:{}}}s:10:\"connection\";s:8:\"database\";s:5:\"delay\";O:25:\"Illuminate\\Support\\Carbon\":4:{s:4:\"date\";s:26:\"2025-12-03 11:26:39.894055\";s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:17:\"America\/Sao_Paulo\";s:18:\"dumpDateProperties\";a:2:{s:4:\"date\";s:26:\"2025-12-03 11:26:39.894055\";s:8:\"timezone\";s:98:\"O:21:\"Carbon\\CarbonTimeZone\":2:{s:13:\"timezone_type\";i:3;s:8:\"timezone\";s:17:\"America\/Sao_Paulo\";}\";}}}"},"telescope_uuid":"a0814cb2-7645-4ebf-9353-c42cc00b414b"}';

        // $json = json_decode($teste);
        // dd($json);
        // $testa = unserialize($json);
        // var_dump($testa);
        $contact = Contact::find(9086);
        $negotiation = Negotiation::find(23);
        $negotiation = (new PipedriveService($contact->company))->getNotes($negotiation->pipedrive_deal_id);
        dump($negotiation);
        // dump($person);
        // (new PipedriveService($contact->company))->createPipelineDeal($contact);
        // $leads = (new PipedriveService($contact->company))->getLeads();
        // $deal = (new PipedriveService($contact->company))
        //     ->updateDeal(
        //         '32',
        //         [
        //             'value' => 1000,

        //         ]
        //     );
        // $leads = (new PipedriveService($contact->company))
        //     ->updateLead(
        //         '9a10c920-01d1-11f1-8d03-277d91746705',
        //         [
        //             'value' => [
        //                 'amount' => 1000,
        //                 'currency' => 'BRL'
        //             ]
        //         ]
        //     );

        // dd($leads);
        // (new PipedriveService($contact->company))->moveDealToStage(27, 21); // função para mover o lead para o stage.
        // $p1p3 = (new PipedriveService($contact->company))->getStages(4);

        // $p1p3 = (new PipedriveService($contact->company))->getPipelines(1);

        // TODO salvar o id do lead no banco, para movimentar os valores de negocio, notas etc

    }

}
