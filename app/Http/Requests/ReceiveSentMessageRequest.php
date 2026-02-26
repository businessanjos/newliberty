<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReceiveSentMessageRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'  => 'required|string|min:3',
            'phone' => 'required|numeric|digits_between:12,13',
            'text'  => 'required|string|min:3',
            'tagId' => 'numeric|nullable'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome é obrigatório.',
            'name.min' => 'O campo nome deve ter pelo menos 3 caracteres.',
            'phone.required' => 'O campo fone é obrigatório.',
            'phone.min' => 'O campo fone deve conter pelo menos 11 caracteres.',
            'text.required' => 'O campo text é obrigatório.',
            'text.min' => 'O campo text deve conter pelo menos 3 caracteres.',
            'tagId' => 'O campo tagId deve ser um número'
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
