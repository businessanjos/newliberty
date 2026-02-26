<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SaveContactRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|min:3',
            'phone' => 'required|min:11',
            'cpfcnpj' => 'required|min:11|max:14',
            'email' => 'required|email',
            'tag' => 'required|exists:tags,id',
            'pipeline' => 'required|exists:kanban_column,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo name é obrigatório.',
            'name.min' => 'O campo name deve ter pelo menos 3 caracteres.',
            'text.required' => 'O campo text é obrigatório.',
            'text.min' => 'O campo text deve conter pelo menos 3 caracteres.',
            'type.required' => 'O campo type é obrigatório.',
            'type.in' => 'O campo type deve ser message ou contact.',
            'contact_id.required' => 'O campo contact_id é obrigatório.',
            'contact_id.exists' => 'O campo contact_id deve existir.',
            'data.required' => 'O campo data é obrigatório.',
            'data.*.value.required' => 'O campo value é obrigatório.',
            'data.*.is_lead.required' => 'O campo is_lead é obrigatório.',
            'data.*.is_lead.boolean' => 'O campo is_lead deve ser boolean.',
            'tag.required' => 'O campo tag é obrigatório.',
            'tag.exists' => 'O campo tag deve existir.',
            'pipeline.required' => 'O campo pipeline é obrigatório.',
            'pipeline.exists' => 'O campo pipeline deve existir.',
            'phone.required' => 'O campo phone é obrigatório.',
            'phone.min' => 'O campo phone deve conter pelo menos 11 caracteres.',
            'cpfcnpj.required' => 'O campo cpfcnpj é obrigatório.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'O campo email deve ser um email.',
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
