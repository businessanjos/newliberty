<?php

namespace App\Jobs;

use App\Services\Evolution\SendMessageService;
use Illuminate\Bus\Queueable;
use Modules\Wpbox\Traits\Whatsapp;
use Modules\Contacts\Models\Contact;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;

class SendEvolutionMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Whatsapp;

    public $tries = 10;
    public $contact;
    public $messages;

    public function __construct(array $messages, Contact $contact)
    {
        $this->messages = $messages;
        $this->contact = $contact;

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
        if ($this->contact->is_instagram) {
            (new SendMessageService)->sendMessageToInstagram($this->messages, $this->contact);
        } else {
            (new SendMessageService)->sendMessageToWhatsApp($this->messages, $this->contact);
        }
    }
}
