<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FollowUpRuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hours' => 'required|numeric|gte:0',
            'minutes' => 'required|numeric|gte:0|lte:59',
        ];
    }

    public function messages(): array
    {
        return [
            'hours.required' => 'As horas são obrigatórias.',
            'hours.*'  => 'Número de horas inválido',
            'minutes.required' => 'Os minutos são obrigatórios.',
            'minutes.*'  => 'Número de minutos inválido'
        ];
    }
}
