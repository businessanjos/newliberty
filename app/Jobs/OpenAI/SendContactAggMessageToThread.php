<?php

namespace App\Jobs\OpenAI;


use Illuminate\Queue\Middleware\WithoutOverlapping;
use Modules\Contacts\Models\Contact;
use App\Models\AggregatedMessageUser;

use App\Services\OpenAI\ProcessMessageService;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendContactAggMessageToThread implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;
    public $backoff = 60;
    public $aggMsg;
    public $contact;
    public $processMsg;

    public function __construct(Contact $contact, AggregatedMessageUser $aggMsg)
    {
        $this->aggMsg = $aggMsg;
        $this->contact = $contact;
        $this->processMsg = new ProcessMessageService();
        if(env('APP_ENV') == "production") {
            $this->onConnection('sqs');
        }

        if(env('APP_ENV') == "local") {
            $this->onConnection('database');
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
        $this->processMsg->addContactAggMsgToThread($this->contact, $this->aggMsg);
    }

}
