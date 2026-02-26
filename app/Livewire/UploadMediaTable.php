<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\UploadMedia;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Storage;

class UploadMediaTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $itemId;

    public function placeholder()
    {
        return view('placeholders.upload-media-table');
    }

    #[On('delete')]
    public function delete()
    {

        $media = UploadMedia::where('id', $this->itemId)->first();

        if ($media) {
            $media->delete();

            if ($media->media) {
                Storage::disk('s3')->delete($media->media);
            }
        }
    }

    public function render()
    {
        $company = Company::find(session('company_id'));
        $medias = UploadMedia::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('description', 'like', '%' . $this->search . '%')
                    ->orWhere('image_name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.upload-media-table', compact('medias'));
    }
}
