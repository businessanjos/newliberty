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

class EditTemplateEvoRequest extends FormRequest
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

        $data = $this;

        return [
            'description' => ['required', 'min:5'],
            'typeMessage' => ['required', new Enum(TemplateTypesEnum::class)],
            'title' => ['prohibits:video_file, doc_file, image_file, audio_file', 'nullable', 'min:5', 'max:60', new OnlyOneVariableRule(), new OnlyAllowedVariablesRule($allowedVars)],
            'text_msg' => [
                    function ($attribute, $value, $fail) use ($data) {
                        $hasOldAudio = isset($data->hasAudio) && $data->hasAudio == '1';
                        $hasAudioFile = isset($data->audio_file) && !is_null($data->audio_file);

                        if (!$value && !$hasOldAudio && !$hasAudioFile) {
                            $fail('O campo Mensagem é obrigatório.');
                        }
                    },
                'nullable', 'min:5', 'max:1024', new OnlyAllowedVariablesRule($allowedVars)],
            'image_file' => ['file','mimes:jpg,jpeg,png', 'nullable', 'max:5120', 'prohibits:video_file, doc_file, title, audio_file'],
            'video_file' => ['file','mimes:mp4', 'nullable', 'max:16384', 'prohibits:image_file, doc_file, title, audio_file'],
            'doc_file'   => ['file','mimes:pdf', 'nullable', 'max:30720', 'prohibits:image_file, video_file, title, audio_file'],
            'audio_file' => ['file', File::types(['mp3'])->max(5 * 1024), 'nullable', 'prohibits:image_file, video_file, title, doc_file']
        ];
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
            'file_msg.required_if' => 'O arquivo é obrigatório.',
            'text_msg.required_without' => 'O campo Mensagem é obrigatório.'
        ];
    }
}
