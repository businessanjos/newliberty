<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FollowUp\SetStatusConversationService;

class SetStatusConversation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setStatus:run';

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
        (new SetStatusConversationService)->setStatusConversationWithAI();
    }
}
