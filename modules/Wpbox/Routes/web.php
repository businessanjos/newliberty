<?php

use App\Http\Controllers\FacebookController;
use App\Http\Controllers\InstagramController;
// use App\Http\Controllers\SimulationController;
use App\Http\Controllers\Webhooks\Asaas\AsaasController;
use App\Http\Controllers\Webhooks\Evolution\EvolutionErrorsController;
use App\Http\Controllers\Webhooks\Evolution\EvolutionMessagesController;
use App\Http\Controllers\Webhooks\Evolution\EvolutionStatusController;
use App\Http\Controllers\Webhooks\Meta\WhatsappController;
use Modules\Wpbox\Http\Controllers\FollowUpRuleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/teste', function () {
  return view('wpbox::setup-instagram.callback');
});

Route::prefix('wpbox')->group(function () {
    Route::get('/', 'WpboxController@index');
});

Route::group([
    'middleware' => ['web', 'impersonate', 'validateSubscription'],
    'namespace' => 'Modules\Wpbox\Http\Controllers'
], function () {
    Route::group([
        'middleware' => ['web', 'auth', 'impersonate', 'XssSanitizer', 'isOwnerOnPro'],
    ], function () {
        //Chat
        Route::get('chat', 'ChatController@index')->name('chat.index');

        // Simulation
        Route::get('simulation', 'SimulationController@index')->name('simulation.index');

        // Cria as threads
        Route::post('createThread', 'SimulationController@createThread');
        // Pega os Contatos
        Route::get('getContact', 'SimulationController@getContact');
        // Cria assistente de IA com base nos prompts
        Route::get('createAssistent', 'SimulationController@createAssistent');
        // Pega a lista de runs atuais
        Route::get('getRuns', 'SimulationController@getRuns');
        // Cria run
        Route::post('createRun', 'SimulationController@createRun');
        // Cria mensagem
        Route::post('createMessage', 'SimulationController@createMessage');
        // Listar mensagens
        Route::post('listMessages', 'SimulationController@listMessages');
        // Recupera lita de Runs
        Route::post('retrieveRun', 'SimulationController@retrieveRun');
        // Corta a mensagem para algo mais humano
        Route::post('sliceResponse', 'SimulationController@sliceResponse');
        // Edita mensagem da thread
        Route::post('editMessage', 'SimulationController@editMessage');
        // Roda as tools no required_action
        Route::post('runTools', 'SimulationController@runTools');

        //Setup
        Route::get('whatsapp/setup', 'DashboardController@setup')->name('whatsapp.setup');
        Route::post('whatsapp/setup', 'DashboardController@savesetup')->name('whatsapp.store');

        // Setup API Oficial
        Route::get('setup-api-oficial', 'DashboardController@setupOficial')->name('setup-api-oficial');
        Route::post('setup-api-oficial', 'DashboardController@savesetupOficial')->name('setup-api-oficial.store');

        //Setup Instagram
        Route::get('setup-instagram', 'DashboardController@setupInstagram')->name('setup-instagram');
        Route::post('setup-instagram', 'DashboardController@saveSetupInstagram')->name('setup-instagram.store');

        Route::post('revoke/facebook', [FacebookController::class, 'revoke'])->name('facebook.revoke');
        Route::post('revoke/instagram', [InstagramController::class, 'revoke'])->name('instagram.revoke');

        //
        Route::resource('follow-up-rule', FollowUpRuleController::class)->only(['create']);

        //Campaigns
        // Route::get('campaigns', 'CampaignsController@index')->name('campaigns.index');
        // Route::get('campaigns/{campaign}/show', 'CampaignsController@show')->name('campaigns.show');
        Route::get('campaigns/create', 'CampaignsController@create')->name('campaigns.create');
        // Route::post('campaigns', 'CampaignsController@store')->name('campaigns.store');
        // Route::put('campaigns/{campaign}', 'CampaignsController@update')->name('campaigns.update');
        // Route::get('campaigns/del/{campaign}', 'CampaignsController@destroy')->name('campaigns.delete');

        //Templates
        // Route::get('templates', 'TemplatesController@index')->name('templates.index');
        // Route::get('templates/create', 'TemplatesController@create')->name('templates.create');
        // Route::post('templates', 'TemplatesController@store')->name('templates.store');
        // Route::get('templates/load', 'TemplatesController@loadTemplates')->name('templates.load');


        //Replies
        Route::get('replies', 'RepliesController@index')->name('replies.index');
        Route::get('replies/{reply}/edit', 'RepliesController@edit')->name('replies.edit');
        Route::get('replies/create', 'RepliesController@create')->name('replies.create');
        Route::post('replies', 'RepliesController@store')->name('replies.store');
        Route::put('replies/{reply}', 'RepliesController@update')->name('replies.update');
        Route::get('replies/del/{reply}', 'RepliesController@destroy')->name('replies.delete');
        Route::get('replies-files/del/{file}', 'RepliesController@deleteFile')->name('replyFile.delete');

        //Deactivate and activate bot
        // Route::get('campaigns/deactivatebot/{campaign}', 'CampaignsController@deactivateBot')->name('campaigns.deactivatebot');
        // Route::get('campaigns/activatebot/{campaign}', 'CampaignsController@activateBot')->name('campaigns.activatebot');

        // //Pause and resume campaign
        // Route::get('campaigns/pause/{campaign}', 'CampaignsController@pause')->name('campaigns.pause');
        // Route::get('campaigns/resume/{campaign}', 'CampaignsController@resume')->name('campaigns.resume');

        // //Report
        // Route::get('campaigns/report/{campaign}', 'CampaignsController@report')->name('campaigns.report');


        //API
        Route::prefix('api/wpbox')->group(function () {
            Route::get('campaings/apis', 'APIController@index')->name('wpbox.api.index');
            Route::get('info', 'APIController@info')->name('api.info');
            Route::get('chats', 'ChatController@chatlist')->name('chat.list');
            Route::get('chat/{contact}', 'ChatController@chatmessages')->name('chat.messages');
            Route::post('send/{contact}', 'ChatController@sendMessageToContact');
            Route::post('sendquickmessage/{contact}', 'ChatController@sendQuickMessageToContact');
            Route::post('sendimage/{contact}', 'ChatController@sendImageMessageToContact');
            Route::post('sendfile/{contact}', 'ChatController@sendDocumentMessageToContact');
            Route::post('assign/{contact}', 'ChatController@assignContact');
            Route::post('activeFollowUp/{contact}', 'ChatController@activeFollowUp');
            Route::post('read/{contact}', 'ChatController@readMessage');

            Route::post('createContact', 'ChatController@createContact');

            // Kanban
            Route::get('get-kanban-list', 'ChatController@getKanbanList');
            Route::get('get-kanban-column-list', 'ChatController@getKanbanColumnList');

            Route::get('contact/{contact}/kanban-status', 'ChatController@getKanbanStatus');
            Route::get('contact/{contact}/kanban-column-status', 'ChatController@getKanbanColumnStatus');

            Route::post('setkanbanstatus/{contact}', 'ChatController@setKanbanStatus');
            Route::post('setchannel/{contact}', 'ChatController@setChannel');
            Route::post('setkanban-column-status/{contact}', 'ChatController@setKanbanColumnStatus');

            // Tag API
            Route::get('gettag/{contact}', 'ChatController@getTag');
            Route::get('getalltagsbycompany', 'ChatController@getAllTags');
            Route::post('createtag', 'ChatController@createTag');
            Route::post('removetag', 'ChatController@removeTag');

            // Users API
            Route::get('getallusersbycompany', 'ChatController@getAllUsers');

            // Countries API
            Route::get('getallcountries', 'ChatController@getAllCountries');

            Route::post('sendaudio/{contact}', 'ChatController@sendAudioMessageToContact');

            Route::get('quickmessages', 'ChatController@getQuickMessages');

            Route::put('/chats/{id}/update-name',  'ChatController@updateName');

        });
    });

    //Webhook
    Route::prefix('webhook/wpbox')->withoutMiddleware(['validateSubscription'])->group(function () {
        Route::post('receive/{token}/connection-update', [EvolutionStatusController::class, 'receiveStatus'])
            ->middleware('throttle:10,1')
            ->name('receive.status');
        // Route::post('receive/errors', [EvolutionErrorsController::class, 'receiveErrors'])
        //     ->middleware('throttle:10,1')
        //     ->name('receive.status');
        Route::get('receive/contact/{contactId}', 'ChatController@getContato');
        Route::get('receive/contacts', 'ChatController@getContatos');
        Route::get('receive/kanbans', 'ChatController@getKanban');
        Route::get('receive/tags', 'ChatController@getTags');
        Route::post('receive/contact', 'ChatController@saveContact');
        Route::post('receive/message', 'ChatController@saveMessage');
        Route::post('receive/sentMessage', 'ChatController@receiveSentMessage')
        ;
        Route::post('receive/{token}/messages-upsert', [EvolutionMessagesController::class, 'receiveMessage'])->name('receive.message');
        Route::post('receive/{tokenViaURL}', 'ChatController@receiveMessage')->name('receive.message.oficial');
        Route::get('receive/{tokenViaURL}', 'ChatController@verifyWebhook');
        // Route::get('sendschuduledmessages', 'CampaignsController@sendSchuduledMessages');
        Route::post('asaas', [AsaasController::class, 'handle'])->name('webhook.asaas');
        Route::post('whatsapp', [WhatsappController::class, 'handle'])->name('webhook.whatsapp');
    });


    //PUBLIC API
    Route::prefix('api/wpbox')->group(function () {
        Route::post('sendtemplatemessage', 'APIController@sendTemplateMessageToPhoneNumber');
        Route::post('sendmessage', 'APIController@sendMessageToPhoneNumber');
        Route::get('getTemplates', 'APIController@getTemplates');
        Route::get('getGroups', 'APIController@getGroups');

        //getCampaigns
        Route::get('getCampaigns', 'APIController@getCampaigns');
        Route::get('getContacts', 'APIController@getContacts');
        Route::post('makeContact', 'APIController@contactApiMake');

        Route::post('sendcampaigns', 'APIController@sendCampaignMessageToPhoneNumber');
    });
    Route::get('/tutorial', function () {
        return view('wpbox::setup-api-oficial.tutorial');
    })->name('tutorial');
});
