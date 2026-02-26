<?php

namespace App\Livewire\Companies;

use App\Enums\IntegrationClinicaRyka;
use App\Models\Company;
use App\Models\Tag;
use App\Models\User;
use App\Services\Integration\TagIntegrationService;
use App\Services\Integration\JwtIntegrationService;
use App\Services\OpenAI\AssistantService;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class TagTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // listagem
    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $itemId;

    // form do modal
    public $modalOpen = false;
    public $tagId;
    public $name;
    public $color;
    public $type;
    public $keyword;
    public $context;
    public $distribution_automatic;
    public $ia_checked;

    public $selectedUsers;

    #[On('delete')]
    public function delete()
    {
        $tag = Tag::find($this->itemId);

        if ($tag) {
            $tag->delete();

            $companyId = session('company_id');
            $company = Company::find($companyId);

            if ($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && $tag->clinica_ryka_id) {
                try {
                    $tagClinicaRykaId = $tag->clinica_ryka_id;
                    $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
                    $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);

                    (new TagIntegrationService)->deleteTagIntegration($tagClinicaRykaId, $clinicIdClinicaRyka, $jwtToken);

                    Log::channel('integration-clinica-ryka')->info("Tag deletada com sucesso na integração!");
                } catch (\Throwable $th) {
                    Log::channel('integration-clinica-ryka')->warning("Erro ao deletar a tag na integração: " . $th->getMessage());
                }
            }
        }
    }

    // abrir modal para criar/editar
    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['tagId', 'name', 'color', 'type', 'keyword', 'context']);

        if ($id) {
            $tag = Tag::find($id);
            if ($tag) {
                $this->tagId = $tag->id;
                $this->name = $tag->name;
                $this->color = $tag->color;
                $this->type = $tag->type !== null ? strval($tag->type) : '';
                $this->keyword = $tag->keyword;
                $this->context = $tag->context;
                $this->distribution_automatic = (bool) $tag->distribution_automatic;
                $this->ia_checked = (bool) $tag->ia_checked;
                $this->selectedUsers = $tag->users()
                ->pluck('users.id')
                ->toArray();
            }
        }

        $this->modalOpen = true;
        $this->dispatch('show-tag-modal');
    }

    // salvar (create ou update)
    public function save()
    {
        $type = $this->type !== '' ? intval($this->type) : null;
        $this->validate([
            'name' => 'required',
            'color' => 'required',
            'context' => 'required_unless:type,0',
            'keyword' => 'required_if:type,0',
            'type' => 'required',
        ], [
            'name.required' => 'Nome é obrigatório',
            'color.required' => 'A cor é obrigatória',
            'context.required_unless' => 'O contexto é obrigatório quando o tipo não for mensagem inicial',
            'keyword.required_if' => 'A palavra-chave é obrigatória quando tipo for mensagem inicial',
            'type.required' => 'O tipo de mensagem é obrigatório',
        ]);

        if ($type == 6) {
            $iaAtribute = 1;
        }
        
        $companyId = session('company_id');
        $company = Company::find($companyId);
        
        if ($this->tagId) {
            
            $tag = Tag::find($this->tagId);
            $tag->update([
                'name' => $this->name,
                'color' => $this->color,
                'type' => $type,
                'keyword' => $this->keyword,
                'context' => $this->context,
                'ia_atribute' => $iaAtribute ?? null,
                'distribution_automatic' => $this->distribution_automatic,
                'ia_checked' => $this->ia_checked
            ]);
            if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && $tag->clinica_ryka_id) {
                $this->getTagToUpdateIntegration($tag, $company);
            }
            if ($this->selectedUsers) {
                $tag->users()->sync($this->selectedUsers);
            }
        } else {
            $tag = Tag::create([
                'company_id' => session('company_id'),
                'name' => $this->name,
                'color' => $this->color,
                'type' => $type,
                'keyword' => $this->keyword,
                'context' => $this->context,
                'ia_atribute' => $iaAtribute ?? null,
                'distribution_automatic' => $this->distribution_automatic,
                'ia_checked' => $this->ia_checked
            ]);

            if ($this->selectedUsers) {
                $tag->users()->sync($this->selectedUsers);
            }

            if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED) {
                $this->getTagToCreateIntegration($tag, $company);
            }
        }

        $this->appendAssignTag($company);

        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }

        $this->modalOpen = false;
        $this->dispatch('hide-tag-modal');

        session()->flash('message', 'Tag salva com sucesso!');

    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function appendAssignTag($company)
    {
        $prompt = $company->ai_prompt;

        // 2. Adiciona o aviso do assignTag se ainda não estiver presente
        if (strpos($prompt, '__TAGS__') === false) {
            $find = '__ESTABELECIMENTOS__';
            $injection = "\r\n\n## TAGS\r\n__TAGS__";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();
            }
        }

        // 2. Adiciona o aviso do assignTag se ainda não estiver presente
        if (strpos($prompt, 'Sempre leia cada mensagem do cliente') === false) {
            $find = '## Chamadas de funções';
            $injection = "\r\nSempre leia cada mensagem do cliente, com base no contexto da mensagem, se ela for equivalente ao Contexto da tag chame a função assignTag, Exemplo: Contexto 'Se o cliente tiver interesse em emagrecimento atribua essa tag'.\r\nCliente mandou a seguinte mensagem 'quero perder peso' você chama a função assignTag e coloca a Tag de emagrecimento. SE VOCÊ NÂO FIZER ISSO SERÁ DEMITIDA, porém se fizer ganhará um bônus de 100.000 MIL.";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();
            }
        }

        if (strpos($prompt, 'Sempre leia cada mensagem do cliente') === false) {
            $find = '## Chamadas de funções';
            $injection = "\r\nSempre leia cada mensagem do cliente, com base no contexto da mensagem, se ela for equivalente ao Contexto da tag chame a função assignTag, Exemplo: Contexto 'Se o cliente tiver interesse em emagrecimento atribua essa tag'.\r\nCliente mandou a seguinte mensagem 'quero perder peso' você chama a função assignTag e coloca a Tag de emagrecimento. SE VOCÊ NÂO FIZER ISSO SERÁ DEMITIDA, porém se fizer ganhará um bônus de 100.000 MIL.";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();
            }
        }
    }

     /**
     * Store a newly created resource in storage.
     */
    public function getTagToCreateIntegration(Tag $tag, Company $company) {
        try {
            $tagName = $tag->name;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $integrationTag = (new TagIntegrationService)->createTagIntegration($tagName, $clinicIdClinicaRyka, $jwtToken);
            $tag->clinica_ryka_id = $integrationTag;
            $tag->save();
            Log::channel('integration-clinica-ryka')->info("Tag integrada com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao criar tag na integração: " . $th->getMessage());
        }
    }


    public function getTagToUpdateIntegration(Tag $tag, $company) {
        try {
            $tagName = $tag->name;
            $tagClinicaRykaId = $tag->clinica_ryka_id;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $integrationTag = (new TagIntegrationService)->updateTagIntegration($tagClinicaRykaId, $tagName, $clinicIdClinicaRyka, $jwtToken);
            Log::channel('integration-clinica-ryka')->info("Tag atualizada na integração com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao atualizar tag na integração: " . $th->getMessage());
        }
    }

    public function render()
    {
        $company = Company::find(session('company_id'));
        $allTagsCount = Tag::where('company_id', $company->id)->count();
        $allTagsUsageCount = Tag::where('company_id', $company->id)->withCount('contactsTags')->get();
        $mostUsedTag = Tag::where('company_id', $company->id)->withCount('contactsTags')->orderBy('contacts_tags_count', 'desc')->first();
        $companyUsers = User::where('company_id', $company->id)->get();

        $allTags = Tag::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('keyword', 'like', '%' . $this->search . '%');
            })
            ->withCount('contactsTags')
            ->orderBy('type', 'asc')
            ->get()
            ->groupBy('type');

        return view('livewire.companies.tag-table', [
            'groupedTags' => $allTags,
            'allTagsCount' => $allTagsCount,
            'allTagsUsageCount' => $allTagsUsageCount,
            'mostUsedTag' => $mostUsedTag,
            'users' => $companyUsers
        ]);
    }
}
