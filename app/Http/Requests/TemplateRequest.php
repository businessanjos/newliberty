<?php

namespace App\Http\Requests;

use App\Enums\TemplateTypesEnum;
use App\Rules\OnlyOneVariableRule;
use App\Enums\TemplateChannelsEnum;
use App\Enums\TemplateCategoriesEnum;
use Illuminate\Validation\Rules\Enum;
use App\Rules\OnlyAllowedVariablesRule;
use Illuminate\Validation\Rules\File;
use Illuminate\Foundation\Http\FormRequest;

class TemplateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        if(isset($this->typeMessage) && ($this->typeMessage == TemplateTypesEnum::APPOINTMENT_CONFIRMATION->value || $this->typeMessage == TemplateTypesEnum::APPOINTMENT_REMINDER->value)){
            $allowedVars = ['nome_completo', 'primeiro_nome', 'data_consulta', 'hora_consulta'];
        }else{
            $allowedVars = ['nome_completo', 'primeiro_nome'];
        }

        if(isset($this->channelMessage) && $this->channelMessage == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
            return [
                'description' => ['required', 'min:5'],
                'typeMessage' => ['required', new Enum(TemplateTypesEnum::class)],
                'channelMessage' => ['required', new Enum(TemplateChannelsEnum::class)],
                'title' => ['prohibits:video_file, doc_file, image_file, audio_file', 'nullable', 'min:5', 'max:60', new OnlyOneVariableRule(), new OnlyAllowedVariablesRule($allowedVars)],
                'text_msg' => ['required_without:audio_file', 'nullable', 'min:5', 'max:1024', new OnlyAllowedVariablesRule($allowedVars)],
                'image_file' => ['file','mimes:jpg,jpeg,png', 'nullable', 'max:5120', 'prohibits:video_file, doc_file, title, audio_file'],
                'video_file' => ['file','mimes:mp4', 'nullable', 'max:16384', 'prohibits:image_file, doc_file, title, audio_file'],
                'doc_file'   => ['file','mimes:pdf', 'nullable', 'max:30720', 'prohibits:image_file, video_file, title, audio_file'],
                'audio_file' => ['file', File::types(['mp3', 'ogg'])->max(5 * 1024), 'nullable', 'prohibits:image_file, video_file, title, doc_file']
            ];
        }else{
            return [
                'description' => ['required', 'min:5'],
                'typeMessage' => ['required', new Enum(TemplateTypesEnum::class)],
                'channelMessage' => ['required', new Enum(TemplateChannelsEnum::class)],
                'typeMeta' => ['required', new Enum(TemplateCategoriesEnum::class)],
                'title' => ['prohibits:video_file, doc_file, image_file', 'nullable', 'min:5', 'max:60', new OnlyOneVariableRule(), new OnlyAllowedVariablesRule($allowedVars)],
                'text_msg' => ['required', 'min:5', 'max:1024', new OnlyAllowedVariablesRule($allowedVars)],
                'button' => ['array', 'nullable'],
                'button.*.type' => ['required_with:button', 'string', 'in:QUICK_REPLY,URL'],
                'button.*.text' => ['required_with:button', 'min:5', 'max:25'],
                'button.*.url' => ['required_if:button.*.type,URL', 'min:5', 'max:2000', 'url', 'nullable'],
                'image_file' => ['file','mimes:jpg,jpeg,png', 'nullable', 'max:5120', 'prohibits:video_file, doc_file, title'],
                'video_file' => ['file','mimes:mp4', 'nullable', 'max:16384', 'prohibits:image_file, doc_file, title'],
                'doc_file' => ['file','mimes:pdf', 'nullable', 'max:30720', 'prohibits:image_file, video_file, title']
            ];
        }

    }

    public function attributes()
    {
        return [
            'description' => 'Nome do template',
            'typeMessage' => 'Tipo de mensagem',
            'channelMessage' => 'Canal',
            'hasMidia' => 'Mídia',
            'typeMeta' => 'Tipo na Meta',
            'hasButton' => 'Botão',
            'title' => 'Título',
            'text_msg' => 'Mensagem',
            'button' => 'Botões',
            'button.*.type' => 'Tipo',
            'button.*.text' => 'Texto',
            'button.*.url' => 'URL',
            'file_msg' => 'Arquivo'
        ];
    }

    public function messages(): array
    {
        return [
            'button.*.text.required_with' => 'O texto do botão é obrigatório.',
            'button.*.type.required_with' => 'O tipo do botão é obrigatório.',
            'file_msg.required_if' => 'O arquivo é obrigatório.',
            'text_msg.required_without' => 'O campo Mensagem é obrigatório.'
        ];
    }
}
