<?php

namespace App\Services\Meta;

use App\Models\TemplatesMeta;

class TemplateCategoryService
{
    public function receiveWebhook($request)
    {
        $entry = $request->entry;
        if(!isset($entry[0]['changes']) || !isset($entry[0]['changes'][0])){
            return ['status' => false];
        }

        $change = $entry[0]['changes'][0];
        if($change['field'] != 'template_category_update'){
            return ['status' => false];
        }

        $template = TemplatesMeta::where('meta_id', $change['value']['message_template_id'])->first();

        if(is_null($template))
        {
            return ['status' => false];
        }

        $category = $change['value']['new_category'];

        $template->update(['meta_category' => $category, 'status' => false, 'reason' => 'Modelo desativado pois houve uma alteração na categoria do modelo']);

        return ['status' => true, 'template_id' => $template->id];
    }
}
