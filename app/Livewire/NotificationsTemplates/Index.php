<?php

namespace App\Livewire\NotificationsTemplates;

use App\Models\NotificationTemplate;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Mockery\Matcher\Not;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;

    public function getTemplates()
    {
        return NotificationTemplate::join('templates_meta as templateMeta', 'templateMeta.id', '=', 'notifications_templates.template_meta_id')
            ->where('templateMeta.company_id', session('company_id'))
            ->select([
                'notifications_templates.*', 
                'templateMeta.description as template_description',
            ]);
    }

    #[On('delete')]
    public function delete()
    {
        $notification = NotificationTemplate::where('id', $this->itemId)->first();
        if ($notification) {
            $notification->delete();
            $this->getTemplates();
        }
    }

    public function render()
    {
        return view('livewire.notifications_templates.index', ['notificationTemplates' => $this->getTemplates()->paginate(10)]);
    }
}
