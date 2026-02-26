<?php

namespace App\Services\Contacts;

use App\Models\CustomField;

class ManageCustomFieldsService
{
    public function saveCustomFields($customFieldsData) {
        $customFields = CustomField::create($customFieldsData);
        return $customFields;
    }
    
    public function updateCustomFields($id, $customFieldsData) {
        $customFields = CustomField::where('id', $id)->update($customFieldsData);
        return $customFields;
    }
    
} 
