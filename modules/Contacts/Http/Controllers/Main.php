<?php

namespace Modules\Contacts\Http\Controllers;

use Modules\Contacts\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Contacts\Exports\ContactsExport;
use Modules\Contacts\Imports\ContactsImport;
use Modules\Contacts\Models\Country;
use Modules\Contacts\Models\Field;
use Modules\Contacts\Models\Group;
use App\Enums\IntegrationClinicaRyka;
use App\Models\Company;
use App\Models\KanbanList;
use App\Models\Tag;
use App\Services\Integration\ContactIntegrationService;
use App\Services\Integration\JwtIntegrationService;
use Illuminate\Support\Facades\Log;

class Main extends Controller
{
    /**
     * Provide class.
     */
    private $provider = Contact::class;

    /**
     * Web RoutePath for the name of the routes.
     */
    private $webroute_path = 'contacts.';

    /**
     * View path.
     */
    private $view_path = 'contacts::contacts.';

    /**
     * Parameter name.
     */
    private $parameter_name = 'contato';

    /**
     * Title of this crud.
     */
    private $title = 'contato';

    /**
     * Title of this crud in plural.
     */
    private $titlePlural = 'contatos';

    private function hasAccessToAIBots()
    {
        $allowedPluginsPerPlan = auth()->user()->company ? auth()->user()->company->getPlanAttribute()['allowedPluginsPerPlan'] : [];
        if ($allowedPluginsPerPlan == null || in_array("flowiseai", $allowedPluginsPerPlan)) {
            return true;
        } else {
            return false;
        }
    }

    private function getFields($class = 'col-md-4', $getCustom = true, $contact = null)
    {
        $fields = [];
        if ($contact != null) {
        $contact = Contact::find($contact);
        $name = $contact->name;
        if (substr($contact->phone, 0, 2) === '55') {
            $phone = substr($contact->phone, 2);
        } else {
            $phone = $contact->phone;
        }
 
        $country_id = $contact->country_id;
        $is_oficial = $contact->is_oficial;
        }
        

        //Avatar
        $fields[0] = ['class' => $class, 'ftype' => 'image', 'name' => 'Avatar', 'id' => 'avatar', 'style' => 'width: 200px; height:200'];

        //Add name field
        $fields[1] = ['value' => isset($name) ? $name : '', 'class' => $class, 'ftype' => 'input', 'name' => 'Name', 'id' => 'name', 'placeholder' => 'Digite o nome', 'required' => true];

        //Add phone field
        $fields[2] = [ 'value' => isset($phone) ? $phone : '', 'class' => $class, 'ftype' => 'input', 'type' => "phone", 'name' => 'Phone', 'id' => 'phone', 'placeholder' => 'Digite o telefone', 'required' => true];

        //Groups
        // $fields[3] = ['class' => $class, 'multiple' => true, 'classselect' => "select2init", 'ftype' => 'select', 'name' => 'Groups', 'id' => 'groups[]', 'placeholder' => 'Select group', 'data' => Group::get()->pluck('name', 'id'), 'required' => true];

        //Country
        $fields[4] = [ 'value' => isset($country_id) ? $country_id : '', 'class' => $class, 'ftype' => 'select', 'name' => 'Country', 'id' => 'country_id', 'placeholder' => 'Select country', 'data' => Country::get()->pluck('name', 'id'), 'required' => true];

        // Canal    
        $fields[6] = [ 'value' => isset($is_oficial) ? $is_oficial : '', 'class' => $class, 'ftype' => 'select', 'name' => 'Canal', 'id' => 'is_oficial', 'placeholder' => 'Selecione Canal', 'data' => [0 => 'WhatsApp Web', 1 => 'WhatsApp Oficial'], 'required' => true];

        //AI Bot enabled
        $customFieldStart = 4;

        if ($this->hasAccessToAIBots()) {
            $customFieldStart = 5;
            $fields[5] = ['value' => isset($contact) ? $contact->enabled_ai_bot : ' ', 'class' => $class, 'ftype' => 'bool', 'name' => 'Ativar respostas de IA', 'id' => 'enabled_ai_bot', 'placeholder' => 'AI Bot replies enabled', 'required' => false];
        }

        if ($getCustom) {
            $customFields = Field::get()->toArray();
            $i = $customFieldStart;
            foreach ($customFields as $filedkey => $customField) {
                $i++;
                $fields[$i] = ['class' => $class, 'ftype' => 'input', 'type' => $customField['type'], 'name' => __($customField['name']), 'id' => "custom[" . $customField['id'] . "]", 'placeholder' => __($customField['name']), 'required' => false];
            }
        }

        //Return fields
        return $fields;
    }


    private function getFilterFields()
    {
        $fields = $this->getFields('col-md-3', false);
        unset($fields[0]);
        $fields[1]['required'] = false;
        $fields[2]['required'] = false;

        // $fields[3]['required'] = false;
        // $fields[3]['multiple'] = false;
        // $fields[3]['id'] = 'group';
        // unset($fields[3]['multiple']);

        $fields[4]['required'] = false;
        $fields[4]['multiple'] = false;
        unset($fields[4]['multiple']);

        unset($fields[5]);

        //unset($fields[2]);
        return $fields;
    }

    /**
     * Auth checker functin for the crud.
     */
    private function authChecker()
    {
        $this->ownerAndStaffOnly();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authChecker();

        // Começa sem orderBy para poder aplicar o sort dinâmico
        $items = $this->provider::query();

        // Nome da tabela do model
        $table = $items->getModel()->getTable();

        // Filtros
        if (isset($_GET['name']) && strlen(trim($_GET['name'])) > 0) {
            $items->where("{$table}.name", 'like', '%' . trim($_GET['name']) . '%');
        }
        if (isset($_GET['phone']) && strlen(trim($_GET['phone'])) > 0) {
            $items->where("{$table}.phone", 'like', '%' . trim($_GET['phone']) . '%');
        }
        if (isset($_GET['country_id']) && strlen($_GET['country_id']) > 0) {
            $items->where("{$table}.country_id", $_GET['country_id']);
        }

        // Ordenação dinâmica
        $sort = request()->get('sort'); // null = sem sort explícito
        $direction = strtolower(request()->get('direction', 'desc'));
        $direction = in_array($direction, ['asc','desc']) ? $direction : 'desc';

        if ($sort === 'name') {
            // usa a coluna varchar "name" da própria tabela
            $items->orderBy("{$table}.name", $direction);
        } elseif ($sort === 'updated_at') {
            $items->orderBy("{$table}.updated_at", $direction);
        } else {
            // ordenação padrão (sem receber sort)
            $items->orderBy("{$table}.id", 'desc');
        }

        // Export
        if (isset($_GET['report'])) {
            return $this->exportCSV($items->with(['fields', 'groups'])->get());
        }

        if (auth()->user()->hasRole('staff') && auth()->user()->manager != 1 ) {
            $items->where('user_id', auth()->user()->id);
        }

        $totalItems = $items->count();
        $perPage = request()->get('perPage', config('settings.paginate'));
        $items = $items->paginate($perPage)->appends(request()->all());

        return view($this->view_path . 'index', ['setup' => [
            'usefilter' => true,
            'title' => __('crud.item_managment', ['item' => __($this->titlePlural)]),
            'subtitle' => $totalItems == 1 ? __('1 Contato') : $totalItems . " " . __('Contacts'),
            'action_link' => route($this->webroute_path . 'create'),
            'action_name' => __('crud.add_new_item', ['item' => __($this->title)]),
            'items' => $items,
            'tags' => Tag::where('company_id', session('company_id'))->get(),
            'kanbanLists' => KanbanList::get(),
            'users' => auth()->user()->hasRole('staff') && auth()->user()->manager != 1 ? User::where('id', auth()->user()->id)->where('company_id', session('company_id'))->get() : User::where('company_id', session('company_id'))->get(),
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $this->getFields(),
            'filterFields' => $this->getFilterFields(),
            'custom_table' => true,
            'parameter_name' => $this->parameter_name,
            'parameters' => count($_GET) != 0,
            'groups' => Group::get(),
        ]]);
    }
    public function exportCSV($contactsToDownload)
    {
        $items = [];
        $cf = Field::get();
        foreach ($contactsToDownload as $key => $contact) {
            $item = [
                'id' => $contact->id,
                'name' => $contact->name,
                'phone' => $contact->phone,
                'avatar' => $contact->avatar,
            ];

            foreach ($cf as $keycf => $scf) {
                $item[$scf->name] = "";
                foreach ($contact->fields as $key => $value) {
                    if ($scf->name == $value['name']) {
                        $item[$value['name']] = $value['pivot']['value'];
                    }
                }
            }

            array_push($items, $item);
        }
        return Excel::download(new ContactsExport($items), 'contacts_' . time() . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authChecker();

        return view($this->view_path . 'edit', [
            'setup' => [
                'title' => __('crud.new_item', ['item' => __($this->title)]),
                'action_link' => route($this->webroute_path . 'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'action' => route($this->webroute_path . 'store'),
            ],
            'fields' => $this->getFields()
        ]);
    }

    public function createContactManualIntegration(Contact $contact, Company $company) {
        try {
            $contactPhone = $contact->phone;
            $contactName = $contact->name;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $userIdClinicaRyka = $company->user_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $contactClinicaRykaId = (new ContactIntegrationService)->createContactManualIntegration($contactPhone, $contactName, $clinicIdClinicaRyka, $userIdClinicaRyka, $jwtToken);
            $contact->clinica_ryka_id = $contactClinicaRykaId;
            $contact->save();
            Log::channel('integration-clinica-ryka')->info("Contato criado de forma manual na integração com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao criar contato na integração: " . $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authChecker();
http://localhost:8000/contacts?page=1#navbar-contactMenu
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'country_id' => 'required',
            'is_oficial' => 'required',
        ]);
        
        $ddi = Country::where('id', $request->country_id)->first();
        $rawPhone = preg_replace('/\D/', '', $request->phone);

        $phone = $this->formatPhoneByType($rawPhone, $request->is_oficial);

        if ($this->contactExists($ddi, $rawPhone, $request->is_oficial)) {
            return redirect()
                ->route($this->webroute_path . 'index')
                ->with('error', 'Já existe um contato com esse telefone.');
        }

        //Create new contact
        $contact = $this->provider::create([
            'name' => $request->name,
            'phone' => $ddi->phone_code . $phone,
            'country_id' => $request->country_id,
            'has_chat' => true,
            'is_oficial' => $request->is_oficial,
            'last_reply_at' => now(),
            'user_id' => auth()->user()->id
        ]);
        $contact->save();

        $companyId = session('company_id');

        $company = Company::find($companyId);

        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED) {
            $this->createContactManualIntegration($contact, $company);
        }

        if ($request->has('avatar')) {
            if (config('settings.use_s3_as_storage', false)) {
                //S3
                $contact->avatar = Storage::disk('s3')->url($request->avatar->storePublicly("uploads/" . $contact->company_id . "/contacts", 's3'));
            } else {
                $contact->avatar = Storage::disk('public_media_upload')->url($request->avatar->store(null, 'public_media_upload'));
            }

            $contact->update();
        }

        // Attaching groups to the contact
        $contact->groups()->attach($request->groups);

        if (isset($request->custom)) {
            $this->syncCustomFieldsToContact($request->custom, $contact);
        }

        return redirect()->route($this->webroute_path . 'index')->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
    }

    private function contactExists($ddi, string $phone, int $isOficial): bool
    {
        $with9  = $this->formatPhone($phone);
        $no9    = $this->unformatPhone($phone);

        $possiblePhones = [];

        if ($isOficial == 1) {
            $possiblePhones = [
                $ddi->phone_code . $with9,
                $ddi->phone_code . $no9, 
            ];
        } else {
            $possiblePhones = [
                $ddi->phone_code . $no9 . '@s.whatsapp.net',
                $ddi->phone_code . $with9 . '@s.whatsapp.net', 
            ];
        }

        return Contact::whereIn('phone', $possiblePhones)
            ->where('is_oficial', $isOficial)
            ->exists();
    }

    private function formatPhoneByType(string $phone, int $isOficial): string
    {
        if ($isOficial == 1) {
            return $this->formatPhone($phone); 
        }

        $phone = $this->unformatPhone($phone); 
        return $phone . '@s.whatsapp.net';
    }
    
    private function formatPhone(string $telefone): string
    {
        // Remove tudo que não é número
        $telefone = preg_replace('/\D/', '', $telefone);

        // Adiciona 9 se tiver 10 dígitos (DDD + número sem 9)
        if (strlen($telefone) === 10) {
            $telefone = substr($telefone, 0, 2) . '9' . substr($telefone, 2);
        }

        return $telefone;
    }

    private function unformatPhone(string $telefone): string
    {
        $telefone = preg_replace('/\D/', '', $telefone);

        if (strlen($telefone) === 11 && substr($telefone, 2, 1) === '9') {
            $telefone = substr($telefone, 0, 2) . substr($telefone, 3);
        }

        return $telefone;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Contact  $contacts
     * @return \Illuminate\Http\Response
     */
    public function edit(Contact $contact)
    {
        $this->authChecker();

        $parameter = $contact->id;

        $fields = $this->getFields('', '', $parameter);

        return view($this->view_path . 'edit', [
            'setup' => [
                'title' => __('crud.edit_item_name', ['item' => __($this->title), 'name' => $contact->name]),
                'action_link' => route($this->webroute_path . 'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'isupdate' => true,
                'action' => route($this->webroute_path . 'update', $parameter),
            ],
            'fields' => $fields,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Contact  $contacts
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->authChecker();

        $ddi = Country::where('id', $request->country_id)->first();
        
        $phone = $this->formatPhone($request->phone); // formata o telefone

        if ($request->is_oficial == 0) {
            $phone .= '@s.whatsapp.net';
        }

        $item = $this->provider::findOrFail($id);
        $item->name = $request->name;
        $item->phone = $ddi->phone_code . $request->phone;
        $item->country_id = $request->country_id;
        $item->is_oficial = $request->is_oficial;
        if ($this->hasAccessToAIBots()) {
            $item->enabled_ai_bot = $request->enabled_ai_bot == "true";
        }

        if ($request->has('avatar')) {
            if (config('settings.use_s3_as_storage', false)) {
                //S3
                $item->avatar = Storage::disk('s3')->url($request->avatar->storePublicly("uploads/" . $item->company_id . "/contacts", 's3'));
            } else {
                $item->avatar = Storage::disk('public_media_upload')->url($request->avatar->store(null, 'public_media_upload'));
            }
        }

        $item->update();

        if (isset($request->custom)) {
            $this->syncCustomFieldsToContact($request->custom, $item);
        }

        // Attaching groups to the contact
        $item->groups()->sync($request->groups);
        $item->update();

        return redirect()->route($this->webroute_path . 'index')->withStatus(__('crud.item_has_been_updated', ['item' => __($this->title)]));
    }

    public function syncCustomFieldsToContact($fields, $contact)
    {
        $contact->fields()->sync([]);
        foreach ($fields as $key => $value) {
            if ($value) {
                $contact->fields()->attach($key, ['value' => $value]);
            }
        }
        $contact->update();
    }

    public function deleteContactIntegration(Contact $contact, Company $company) {
        try {
            $contactName = $contact->name;
            $contactClinicaRykaId = $contact->clinica_ryka_id;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            (new ContactIntegrationService)->deleteContactIntegration($contactClinicaRykaId, $jwtToken);
            Log::channel('integration-clinica-ryka')->info("Contato $contactName deletado com sucesso na integração!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao deletar contato $contactName na integração!");
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Contact  $contacts
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authChecker();
        $item = $this->provider::findOrFail($id);
        $item->kanbanTasks()->delete();
        $item->appointments()->delete();
        $companyId = session('company_id');
        $company = Company::find($companyId);
        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && !is_null($item->clinica_ryka_id)) {
            $this->deleteContactIntegration($item, $company);
        }
        $item->delete();
        return redirect()->route($this->webroute_path . 'index')->withStatus(__('crud.item_has_been_removed', ['item' => __($this->title)]));
    }

    public function bulkremove($ids)
    {
        $this->authChecker();
        $ids = explode(",", $ids);
        $this->provider::destroy($ids);

        // Return a JSON response
        return response()->json([
            'status' => 'success',
            'message' => __('crud.items_have_been_removed', ['item' => __($this->titlePlural)])
        ], 200);
    }

    public function assignTag($ids, $tagId)
    {
        $idsArray = explode(',', $ids);
        $tag = Tag::find($tagId);

        foreach ($idsArray as $contactId) {
            $contact = Contact::find($contactId);

            if ($contact) {
            // Se já tiver a mesma tag, retorna erro
            if ($contact->tags()->find($tagId)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Contato ' . $contact->name . ' já tem a tag ' . $tag->name,
                    'redirect' => route('contacts.index'),
                ]);
            }

            // Remove todas as tags do mesmo tipo do contato
            $tagsType = $contact->tags()
                ->where('type', $tag->type)
                ->where('replaceable', 1)
                ->pluck('tag_id');

            if ($tagsType->isNotEmpty()) {
                $contact->tags()->detach($tagsType);
            }

            // Adiciona a nova tag
            $contact->tags()->syncWithoutDetaching([$tagId]);
        }

        }

        return response()->json([
            'status' => 'success',
            'tag' => $tag->name,
            'redirect' => route('contacts.index'),
            'message' => 'Tag ' . $tag->name . ' atribuída com sucesso!'
        ]);
    }

    public function removeTag($ids, $tagId)
    {
        $idsArray = explode(',', $ids);
        $tag = Tag::find($tagId);

        foreach ($idsArray as $contactId) {
            $contact = Contact::find($contactId);

            if ($contact) {
                $contact->tags()->detach([$tagId]);
            }
        }

        return response()->json([
            'status' => 'success',
            'tag' => $tag->name,
            'redirect' => route('contacts.index'),
            'message' => 'Tag ' . $tag->name . ' removida com sucesso!'
        ]);
    }

    public function assignUser($ids, $userId)
    {
        $idsArray = explode(',', $ids);

        $userId = $userId === 'null' ? null : $userId;
        $userName = $userId ? User::find($userId)->name : 'IA';

        foreach ($idsArray as $contactId) {
            $contact = Contact::find($contactId);
            if ($contact) {
                $contact->user_id = $userId; 
                $contact->save();
            }
        }

        return response()->json([
            'status' => 'success',
            'user' => $userName,
            'redirect' => route('contacts.index'),
            'message' => 'Usuário ' . $userName . ' atribuído com sucesso!'
        ]);
    }

    public function toggleFollowUp($ids, Request $request)
    {
        $state = $request->query('state', 0); // padrão 0 se não enviado
        $idsArray = explode(',', $ids);

        foreach ($idsArray as $contactId) {
            $contact = Contact::find($contactId);
            if ($contact) {
                $contact->active_followup = $state == 1;
                $contact->save();
            }
        }

        return response()->json([
            'status' => 'success',
            'redirect' => route('contacts.index'),
            'message' => 'Follow Up ' . ($state == 1 ? 'ativado' : 'desativado') . ' com sucesso!'
        ]);
    }

    public function assigntogroup($ids)
    {
        $this->authChecker();
        $ids = explode(",", $ids);
        $group = Group::find($_GET['group_id']);

        if (!$group) {
            // Group not found, return an error response
            return response()->json([
                'status' => 'error',
                'message' => __('No group selected')
            ], 404);
        }

        $group->contacts()->syncWithoutDetaching($ids);

        // Return a JSON response
        return response()->json([
            'status' => 'success',
            'message' => __('crud.items_has_been_updated', ['item' => __($this->titlePlural)])
        ], 200);
    }

    public function removefromgroup($ids)
    {
        $this->authChecker();
        $ids = explode(",", $ids);
        $group = Group::find($_GET['group_id']);

        if (!$group) {
            // Group not found, return an error response
            return response()->json([
                'status' => 'error',
                'message' => __('No group selected')
            ], 404);
        }

        $group->contacts()->detach($ids);

        // Return a JSON response
        return response()->json([
            'status' => 'success',
            'message' => __('crud.items_has_been_updated', ['item' => __($this->titlePlural)])
        ], 200);
    }

    public function importindex()
    {
        $groups = Group::pluck('name', 'id');
        return view("contacts::" . $this->webroute_path . 'import', ['groups' => $groups]);
    }

    public function import(Request $request)
    {

        $lastContact = $this->provider::orderBy('id', 'desc')->first();
        Excel::import(new ContactsImport, $request->csv);

        //Assign to group
        if ($request->group) {
            //Get the contacts, that are newer than the previous id
            $contactToApply = null;
            if ($lastContact) {
                $contactToApply = $this->provider::where('id', '>', $lastContact->id)->pluck('id');
            } else {
                $contactToApply = $this->provider::pluck('id');
            }
            if ($contactToApply) {
                $group = Group::find($request->group);
                $group->contacts()->attach($contactToApply);
            }
        }
        return redirect()->route($this->webroute_path . 'index')->withStatus(__('Contacts imported'));
    }

    
}
