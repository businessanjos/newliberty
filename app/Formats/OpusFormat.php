<?php

namespace App\Formats;

use FFMpeg\Format\Audio\DefaultAudio;

class OpusFormat extends DefaultAudio
{
    public function __construct()
    {
        $this->audioCodec = null; // Define o codec que será usado
    }

    public function getAvailableAudioCodecs()
    {
        // Esta lista branca é necessária, senão a biblioteca lança uma exceção
        return ['libopus'];
    }
}
