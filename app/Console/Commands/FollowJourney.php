<?php

namespace App\Console\Commands;

use App\Services\FollowUp\FollowJourneyService;
use Illuminate\Console\Command;

class FollowJourney extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'followJourney:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rotina para enviar follow Journey';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        (new FollowJourneyService)->setStatusConversationWithAI();
    }
}
