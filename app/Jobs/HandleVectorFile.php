<?php

namespace App\Jobs;

use App\Helpers\OpenAiHelper;
use DateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HandleVectorFile implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;
    public $vectorId;
    public $fileId;

    /**
     * Create a new job instance.
     */
    public function __construct($fileId, $vectorId)
    {
        $this->vectorId = $vectorId;
        $this->fileId = $fileId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            (new OpenAiHelper)->createVectorStoreFile($this->fileId, $this->vectorId);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function retryUntil(): DateTime
    {
        return now()->addSeconds(30);
    }
}
