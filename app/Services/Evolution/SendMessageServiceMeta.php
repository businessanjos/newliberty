<?php

namespace App\Services\Evolution;

use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Traits\Instagram;
use Modules\Wpbox\Traits\Whatsapp;

class SendMessageServiceMeta
{
    use Whatsapp, Instagram;

    public function sendMessageToOficialWPP(Message $message,$contact)
    {
        $this->sendMessageToWhatsApp($message, $contact);
    }

    public function sendMessageToOficialInstagram(Message $message, $contact)
    {
        $this->sendMessageToInstagram($message, $contact);
    }
}
