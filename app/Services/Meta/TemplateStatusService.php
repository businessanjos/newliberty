<?php

namespace App\Services\Meta;

use App\Models\TemplatesMeta;

class TemplateStatusService
{
    public function receiveWebhook($request)
    {
        $entry = $request->entry;
        if(!isset($entry[0]['changes']) || !isset($entry[0]['changes'][0])){
            return ['status' => false];
        }

        $change = $entry[0]['changes'][0];
        if($change['field'] != 'message_template_status_update'){
            return ['status' => false];
        }

        $template = TemplatesMeta::where('meta_id', $change['value']['message_template_id'])->first();

        if(is_null($template))
        {
            return ['status' => false];
        }

        $status = $change['value']['event'];

        $template->update(['meta_status' => $status, 'status' => ($status != 'REJECTED')]);

        return ['status' => true, 'template_id' => $template->id];
    }
}
