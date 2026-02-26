<?php

namespace App\Livewire\Templates\Edit;

use App\Models\TemplatesEvo;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Index extends Component
{
    public $types;
    public $hasDate;
    public $showField;
    public $image_file = '';
    public $video_file = '';
    public $doc_file = '';
    public $audio_file = '';
    public $hasOldFile = false;
    public TemplatesEvo $templateEvo;

    public function getShowField()
    {
        if(is_null($this->templateEvo->header_format))
        {
            return '';
        }

        if(!is_null($this->templateEvo->header_text))
        {
            return 'title';
        }

        $this->hasOldFile = true;

        return mb_strtolower($this->templateEvo->header_format);
    }

    public function getOldFile()
    {
        if(!is_null($this->templateEvo->header_text) || is_null($this->templateEvo->header_format))
        {
            return;
        }

        if($this->templateEvo->header_format == "DOCUMENT")
        {
            $this->doc_file = Storage::disk('s3')->url($this->templateEvo->header_midia);
            return;
        }

        if($this->templateEvo->header_format == "AUDIO")
        {
            $this->audio_file = 'data:audio/mp3;base64,'.base64_encode(Storage::disk('s3')->get($this->templateEvo->header_midia));
            return;
        }

        if($this->templateEvo->header_format == "VIDEO")
        {
            $this->video_file = Storage::disk('s3')->url($this->templateEvo->header_midia);
            return;
        }

        if($this->templateEvo->header_format == "IMAGE")
        {
            $this->image_file = Storage::disk('s3')->url($this->templateEvo->header_midia);
            return;
        }
    }

    public function mount()
    {
        if($this->templateEvo->company_id != session('company_id'))
        {
            return redirect()->back();
        }
        $this->showField = $this->getShowField();
        $this->getOldFile();
    }

    public function render()
    {
        return view('livewire.templates.edit.index');
    }
}
