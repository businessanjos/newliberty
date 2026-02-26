<?php

namespace App\Http\Controllers\Webhooks\Evolution;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\Evolution\ReceiveMessageService;
use App\Services\OpenAI\ProcessAudioService;
use App\Services\OpenAI\ProcessMediaService;

class EvolutionMessagesController extends Controller
{
    public function receiveMessage(Request $request, $token)
    {
        $transcription = null;
        $media = null;

        try {
            $data = $request->data;

            switch ($data['messageType']) {
                case 'audioMessage':
                    try {
                        $audioUrl = (new ProcessMediaService)->handleFile($request, $token);
                        $media = [
                            'url' => $audioUrl,
                            'type' => 'audioMessage'
                        ];
                        $transcription = (new ProcessAudioService)->transcriptAudioToText($request, $token);
                    } catch (\Throwable $th) {
                        return response()->json(['send' => true], 200);
                    }
                    
                    break;
                case 'imageMessage':
                    $imageUrl = (new ProcessMediaService)->handleFile($request, $token);
                    $media = [
                        'url' => $imageUrl,
                        'type' => 'imageMessage'
                    ];
                    break;
                case 'documentMessage':
                    $documentUrl = (new ProcessMediaService)->handleFile($request, $token);
                    $media = [
                        'url' => $documentUrl,
                        'type' => 'documentMessage'
                    ];
                    break;
                case 'videoMessage':
                    $videoUrl = (new ProcessMediaService)->handleFile($request, $token);
                    $media = [
                        'url' => $videoUrl,
                        'type' => 'videoMessage'
                    ];
                    break;

                default:
                    break;
            }
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning($th->getMessage());
            return response()->json(['send' => false, 'error' => $th->getMessage()], 500);
        }

        try {
            (new ReceiveMessageService)->queueReceivedMessage($request, $token, $transcription, $media);
            return response()->json(['send' => true], 200);
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning($th->getMessage());
            return response()->json(['send' => false, 'error' => $th->getMessage()], 500);
        }
    }
}
