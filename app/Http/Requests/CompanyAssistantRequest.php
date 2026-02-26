<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyAssistantRequest extends FormRequest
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
            'name' => 'required',
            // 'methods' => 'required',
            // 'price' => 'required',
            // 'treatment_price' => 'required',
            // 'doctor' => 'required',
            'personality_id' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'name' => 'O campo :attribute é obrigatório',
            'methods' => 'O campo :attribute é obrigatório',
            'price' => 'O campo :attribute é obrigatório',
            'treatment_price' => 'O campo :attribute é obrigatório',
            'doctor' => 'O campo :attribute é obrigatório',
            'personality_id' => 'O campo :attribute é obrigatório'
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nome do assistente',
            'methods' => 'Métodos',
            'price' => 'Valor da consulta',
            'treatment_price' => 'Valor do tratamento',
            'doctor' => 'Doutor(a)',
            'personality_id' => 'Personalidade'
        ];
    }
}
