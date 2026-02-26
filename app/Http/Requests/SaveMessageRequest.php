<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SaveMessageRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contact_id' => 'required|exists:contacts,id',
            'data' => 'required',
            'data.*.value' => 'required',
            'data.*.is_lead' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'contact_id.required' => 'O campo contact_id é obrigatório.',
            'contact_id.exists' => 'O campo contact_id deve existir.',
            'data.required' => 'O campo data é obrigatório.',
            'data.*.value.required' => 'O campo value é obrigatório.',
            'data.*.is_lead.required' => 'O campo is_lead é obrigatório.',
            'data.*.is_lead.boolean' => 'O campo is_lead deve ser boolean.'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
            'status' => 'erro',
            'message' => 'Erro de validação',
            'errors' => $validator->errors()
        ], 400));
    }
}
