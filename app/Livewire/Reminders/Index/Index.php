<?php

namespace App\Livewire\Reminders\Index;

use App\Models\Reminder;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Services\Reminder\ReminderService;
use Google\Service\AppHub\Channel;
use App\Models\TemplatesMeta;
use App\Models\TemplatesEvo;
use Livewire\Component;
use App\Enums\TemplateTypesEnum;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $channel;
    public $types;
    public $search;
    public $templates;
    public $templatesEvo;
    public $reminderId;

    public function refreshReminder() {

    }

    #[On('deleteReminder')]
    public function deleteReminder() {
        (new ReminderService)->deleteReminder($this->reminderId);

        $this->dispatch('Lembrete deletado com sucesso!');
    }

    public function getReminders()
    {

        if (auth()->user()) {
            $reminders = Reminder::where('company_id', session('company_id'))
            ->with(['templatesEvo', 'templatesMeta'])
            ->where(function ($query) {
                        $query->where('description', 'like', '%' . trim($this->search) . '%');
                    })
            ->when($this->channel == 'web' || $this->channel == 'Web', function ($query) {
                $query->whereNotNull('template_evo_id');
            })
            ->when($this->channel == 'meta' || $this->channel == 'Oficial', function ($query) {
                $query->whereNotNull('template_meta_id');
            })
            ->when($this->types, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->whereHas('templatesMeta', function ($q) {
                        $q->where('template_types_id', $this->types);
                    })
                    ->orWhereHas('templatesEvo', function ($q) {
                        $q->where('template_types_id', $this->types);
                    });
                });
            })
            ->select(['id',
            'description',
            'company_id',
            'user_id',
            'template_evo_id',
            'template_meta_id',
            'hours_before',
            'days_before',
            ])
            ->orderBy('created_at', 'desc');

            return $reminders;
        }
    }
    public function render()
    {
        return view('livewire.reminders.index.index', ['reminders' => $this->getReminders()?->paginate(10)]);
    }
}
