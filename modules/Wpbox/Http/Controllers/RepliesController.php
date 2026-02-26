<?php

namespace Modules\Wpbox\Http\Controllers;

use App\Helpers\OpenAiHelper;
use Modules\Wpbox\Models\Reply;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssistantRequest;
use Illuminate\Support\Facades\Storage;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\ReplyFile;

class RepliesController extends Controller
{
    private $openAI;
    
    /**
     * Provide class.
     */
    private $provider = Reply::class;

    /**
     * Web RoutePath for the name of the routes.
     */
    private $webroute_path = 'replies.';

    /**
     * View path.
     */
    private $view_path = 'wpbox::replies.';

    /**
     * Parameter name.
     */
    private $parameter_name = 'assistente';

    /**
     * Title of this crud.
     */
    private $title = 'assistente';

    /**
     * Title of this crud in plural.
     */
    private $titlePlural = 'assistentes';

    private function getFields($class = 'col-md-4', $type = 'bot')
    {
        $fields = [];

        //Add name field
        $fields[0] = ['class' => $class, 'ftype' => 'input', 'name' => 'Name', 'id' => 'name', 'placeholder' => 'Enter name', 'required' => true];

        //Add text field
        $fields[1] = ['class' => $class, 'ftype' => 'textarea', 'name' => 'Reply text', 'id' => 'text', 'placeholder' => 'Enter reply text', 'required' => true, 'additionalInfo' => __('Text that will be send to contact. You can also use {{name}},{{phone}} on any other custom field name')];

        //Type
        $fields[2] = ['class' => $class, 'value' => "1", 'ftype' => 'select', 'name' => 'Reply type', 'id' => 'type', 'placeholder' => 'Select reply type', 'data' => ['1' => __('Just a quick reply'), '2' => __('Reply bot: On exact match'), '3' => __('Reply bot: When message contains'), '4' => __('Welcome reply - when client send the first message')], 'required' => true];

        //Add trigger field
        $fields[3] = ['class' => $class, 'ftype' => 'input', 'name' => 'Trigger', 'id' => 'trigger', 'placeholder' => 'Enter bot reply trigger', 'required' => false];

        //If type is bot
        if ($type == 'bot') {
            // Add header field
            $fields[4] = ['class' => $class, 'additionalInfo' => "Optional, header text", 'ftype' => 'input', 'name' => 'Header', 'id' => 'header', 'placeholder' => 'Enter header', 'required' => false];

            $fields[5] = ['class' => $class, 'additionalInfo' => "Optional, footer text", 'ftype' => 'input', 'name' => 'Footer', 'id' => 'footer', 'placeholder' => 'Enter footer', 'required' => false];

            $fields[6] = ['class' => $class, 'separator' => "Option 1: Bot with reply buttons", 'additionalInfo' => "Optional, button1 text", 'ftype' => 'input', 'name' => 'Button1', 'id' => 'button1', 'placeholder' => 'Enter button1', 'required' => false];

            $fields[7] = ['class' => $class, 'additionalInfo' => "Optional, button1 ID", 'ftype' => 'input', 'name' => 'Button1 ID', 'id' => 'button1_id', 'placeholder' => 'Enter button1 ID', 'required' => false];

            $fields[8] = ['class' => $class, 'additionalInfo' => "Optional, button2 text", 'ftype' => 'input', 'name' => 'Button2', 'id' => 'button2', 'placeholder' => 'Enter button2', 'required' => false];

            $fields[9] = ['class' => $class, 'additionalInfo' => "Optional, button2 ID", 'ftype' => 'input', 'name' => 'Button2 ID', 'id' => 'button2_id', 'placeholder' => 'Enter button2 ID', 'required' => false];

            $fields[10] = ['class' => $class, 'additionalInfo' => "Optional, button3 text", 'ftype' => 'input', 'name' => 'Button3', 'id' => 'button3', 'placeholder' => 'Enter button3', 'required' => false];

            $fields[11] = ['class' => $class, 'additionalInfo' => "Optional, button3 ID", 'ftype' => 'input', 'name' => 'Button3 ID', 'id' => 'button3_id', 'placeholder' => 'Enter button3 ID', 'required' => false];

            $fields[12] = ['class' => $class, 'separator' => "Option 2: Bot with button link - CTA URL", 'additionalInfo' => "The button name", 'ftype' => 'input', 'name' => 'Button name', 'id' => 'button_name', 'placeholder' => 'Enter button name', 'required' => false];

            $fields[13] = ['class' => $class, 'additionalInfo' => "Button URL - Link", 'ftype' => 'input', 'name' => 'Button link', 'id' => 'button_url', 'placeholder' => 'Enter button url', 'required' => false];
        }
        //Return fields
        return $fields;
    }

    public function __construct()
    {
        $this->openAI = new OpenAiHelper;
    }


    private function getFilterFields()
    {
        $fields = $this->getFields('col-md-3', 'qr');
        $fields[0]['required'] = true;
        unset($fields[1]);
        unset($fields[2]);
        unset($fields[3]);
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

        //Check if this is Quick Reply only view, ?type=qr
        //Use request
        $isQuickReplies = request()->has('type') && request()->get('type') === 'qr';
        $items = $this->provider::orderBy('id', 'desc');
        $items = $items->paginate(config('settings.paginate'));

        //Regular, bot ant template based bot
        $setup = [
            'usefilter' => null,
            'title' => __('Gerenciar assistentes'),
            // 'action_link' => route('campaigns.create', ['type' => 'bot']),
            // 'action_name' => __('Create template based bot'),
            'action_link2' => route($this->webroute_path . 'create'),
            'action_name2' => "Criar assistente",
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $this->getFields('col-md-3', 'bot'),
            'filterFields' => $this->getFilterFields(),
            'custom_table' => true,
            'parameter_name' => $this->parameter_name,
            'parameters' => count($_GET) != 0,
            'hidePaging' => !$isQuickReplies,
        ];

        if ($isQuickReplies) {
            $setup['title'] = __('Quick Replies management');
            $setup['action_link'] = route($this->webroute_path . 'create', ['type' => "reply"]);
            $setup['action_name'] = __('Create new reply');
            unset($setup['action_link2']);
            unset($setup['action_name2']);
        }

        return view($this->view_path . 'index', ['setup' => $setup]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authChecker();

        return view('app.replies.create', [
            'setup' => [
                'title' => "Criar bots",
                'action_link' => route($this->webroute_path . 'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                // 'action' => route($this->webroute_path . 'update', $parameter),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AssistantRequest $request)
    {
        $this->authChecker();

        //Create new field
        $item = Reply::create([
            'name' => $request->name,
            'behavior' => $request->behavior,
            'welcome_message' => $request->welcome_message,
            'description' => $request->description,
            'instructions' => $request->instructions,
        ]);

        if ($request->upload_file) {
            foreach ($request->upload_file as $file) {
                $path = $file->store('OpenAIFiles', 'public_uploads');

                $storedFile = $item->files()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $path
                ]);

                $this->openAI->uploadFile($storedFile, $item);
            }
        }

        $assistant = $this->openAI->createAssistant($item);

        $item->update([
            'external_assistant_id' => $assistant['id'],
            'external_vector_store_id' => $assistant['tool_resources']['file_search']['vector_store_ids'][0],
        ]);

        return redirect()->route($this->webroute_path . 'edit', $item->id)->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Contact  $contacts
     * @return \Illuminate\Http\Response
     */
    public function edit(Reply $reply)
    {
        $this->authChecker();

        return view('app.replies.edit', [
            'setup' => [
                'title' => "Editar bot",
                'action_link' => route($this->webroute_path . 'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                // 'action' => route($this->webroute_path . 'update', $parameter),
            ],
            'reply' => $reply,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Contact  $contacts
     * @return \Illuminate\Http\Response
     */
    public function update(AssistantRequest $request, $id)
    {   
        $this->authChecker();
        $item = $this->provider::findOrFail($id);
        
        $item->update([
            'name' => $request->name,
            'link_schedule' => $request->link_schedule,
            'methods' => $request->methods,
            'price' => $request->price ? number_format(str_replace(',', '.', $request->price), 2, '.', '') : 0,
            'treatment_price' => $request->treatment_price ? number_format(str_replace(',', '.', $request->treatment_price), 2, '.', '') : 0,
            'doctor' => $request->doctor,
            'description' => $request->description,
            'instructions' => $request->instructions
        ]);

        $this->openAI->editAssistant($item);
        
        if ($request->upload_file) {
            foreach ($request->upload_file as $file) {
                $path = $file->store('OpenAIFiles', 'public_uploads');

                $storedFile = $item->files()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $path
                ]);

                $this->openAI->uploadFile($storedFile, $item);
            }
        }

        return redirect()->route($this->webroute_path . 'edit', $id)->withStatus(__('crud.item_has_been_updated', ['item' => 'Assistente']));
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

        $this->openAI->deleteAssistant($item);

        $item->delete();
        return redirect()->route($this->webroute_path . 'edit', $id)->withStatus(__('crud.item_has_been_removed', ['item' => __($this->title)]));
    }

    public function deleteFile($id)
    {
        $this->authChecker();
        $item = ReplyFile::findOrFail($id);

        $item->delete();
        // return redirect()->route($this->webroute_path . 'edit', $itemId)->withStatus(__('crud.item_has_been_removed', ['item' => __($this->title)]));
    }
}
