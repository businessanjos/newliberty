<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditReminderRequest extends FormRequest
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
            'description' => 'required|min:5',
            'hours_before' => 'nullable|required_without:days_before|date_format:H:i|after_or_equal:00:05',
            'days_before' => 'nullable|required_without:hours_before|integer|min:0',
            'types' => 'required|exists:template_types,id',
            'templateId' => 'required',

        ];
    }

    public function attributes():array {
        return [
            'description' => 'Descrição',
            'hours_before' => 'Horas Antes',
            'days_before' => 'Dias Antes',
            'types' => 'Tipo do Template',
            'templateId' => 'Template',

        ];
    }

    public function messages(): array
{
    return [
        'description.required' => 'O campo descrição é obrigatório.',
        'hours_before.required_without' => 'Preencha os dias ou o horário do lembrete.',
        'hours_before.date_format' => 'O formato da hora deve ser HH:MM.',
        'hours_before.after_or_equal' => 'O horário não pode ser inferior a 5 minutos.',
        'days_before.required_without' => 'Preencha os dias ou o horário do lembrete.',
        'days_before.integer' => 'O campo dias deve ser um número inteiro.',
        'types.required' => 'O campo tipo do template é obrigatório.',
        'canal.required' => 'O campo canal é obrigatório.',
        'templateId.required' => 'O template é obrigatório.',
    ];
}
}
