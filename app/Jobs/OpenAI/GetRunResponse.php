<?php

namespace App\Jobs\OpenAI;

use App\Enums\MessageStatus;
use App\Jobs\SendEvolutionMessage;
use App\Models\AggregatedMessageUser;
use App\Services\MCP\MCPClient;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Modules\Contacts\Models\Contact;

use App\Services\OpenAI\ProcessMessageService;
use App\Services\OpenAI\ResponseService;
use App\Services\OpenAI\RunService;
use App\Services\OpenAI\ThreadService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class GetRunResponse implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;
    public $contact;
    public $aggMsg;
    public $runService;
    public $mcpClient;

    public function __construct(Contact $contact, AggregatedMessageUser $aggMsg)
    {
        $this->contact = $contact;
        $this->aggMsg = $aggMsg;
        $this->runService = new RunService();
        $this->mcpClient = new MCPClient();

        if(env('APP_ENV') == "production") {
            $this->onConnection('sqs');
        }

        if(env('APP_ENV') == "local") {
            $this->onConnection('sqs-dev');
        }
    }

    public function middleware()
    {
        return [
            (new WithoutOverlapping($this->contact->id))->releaseAfter(60)
        ];
    }

    public function handle(): void
    {
        $run = $this->runService->getRun($this->contact->external_thread_id, $this->aggMsg->run_id);

        if($run['status'] == "completed"){
            $messages = $this->runService->listRunMessages($this->contact->external_thread_id, $this->aggMsg->run_id);
            (new ProcessMessageService)->createAndSendMessages($messages, $this->aggMsg->run_id, $this->contact, $this->aggMsg);
            $this->aggMsg->update(['step' => MessageStatus::SCHEDULED]);
            $this->aggMsg->messages()->update(['step' => MessageStatus::SCHEDULED]);
            $this->aggMsg->update(['tries' => 0]);
            return;
        }

        if($run['status'] == "in_progress"){
            GetRunResponse::dispatch($this->contact, $this->aggMsg)->delay(now()->addSeconds(15));
            $this->aggMsg->update(['tries' => 0]);
            return;
        }

        if($run['status'] == "queued"){
            $count = $this->aggMsg->tries + 1;
            $this->aggMsg->update(['tries' => $count]);
            if($count >= 10){
                (new RunService)->cancelRun($this->contact->external_thread_id, $this->aggMsg->run_id);
                $contact = (new ThreadService)->createNewCopyThread($this->contact);
                ProcessContacMessageWithAI::dispatch($contact, $this->aggMsg)->delay(now()->addSeconds(15));
                $this->aggMsg->update(['tries' => 0]);
                return;
            }
            GetRunResponse::dispatch($this->contact, $this->aggMsg)->delay(now()->addSeconds(15));
            return;
        }

        if($run['status'] == "requires_action"){
            $runResponse = $run['required_action']['submit_tool_outputs']['tool_calls'];
            $this->mcpClient->processRunActions($runResponse,$this->contact->external_thread_id, $this->aggMsg->run_id, $this->contact);
            GetRunResponse::dispatch($this->contact, $this->aggMsg)->delay(now()->addSeconds(15));
            $this->aggMsg->update(['tries' => 0]);
            return;
        }

        if($run['status'] == "expired" || $run['status'] == "canceled" || $run['status'] == "failed"){
            $this->aggMsg->update(['tries' => 0]);
            ProcessContacMessageWithAI::dispatch($this->contact, $this->aggMsg)->delay(now()->addSeconds(5));
            return;
        }

        Log::channel('open-ai-runs')->warning('A run '.$this->aggMsg->run_id.' da thread '.$this->contact->external_thread_id.' retornou com o status '. $run['status']);

    }

}
