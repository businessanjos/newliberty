<?php

use App\Helpers\OpenAiHelper;
use App\Http\Controllers\AccountsController;
use App\Http\Controllers\AITrainingController;
use App\Http\Controllers\ApresentationController;
use App\Http\Controllers\Auth\MyWelcomeController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\ConfirmTransferController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\CRUD\PostsController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\FollowJourneyController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\ImportContactController;
use App\Http\Controllers\InstagramController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\IntegrationsController;
use App\Http\Controllers\KanbanBoardController;
use App\Http\Controllers\KanbanColumnController;
use App\Http\Controllers\LeadsDistributionController;
use App\Http\Controllers\ManageCustomFieldsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationTemplatesController;
use App\Http\Controllers\ObjectionsController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PlansController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LostReasonNegotiationController;
use App\Http\Controllers\PipedriveController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RequestTransferController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserAgendaController;
use App\Http\Middleware\VerifyCsrfToken;
use App\Jobs\HandleOpenAiMessage;
use App\Livewire\Contacts\ManageCustomFields;
use App\Models\Kanban;
use App\Models\KanbanLanes;
use App\Models\KanbanTags;
use App\Models\Account;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Modules\Contacts\Models\Contact;
use Spatie\WelcomeNotification\WelcomesNewUsers;
require_once __DIR__ . '/../app/Helpers/ColorHelper.php';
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
Route::get('/', [FrontEndController::class, 'index'])->name('landing');
Route::get('/new', [FrontEndController::class, 'register'])->name('newcompany.register');
Route::get('/' . config('settings.url_route', 'company') . '/{alias}', [FrontEndController::class, 'company'])->name('vendor');
Route::get('/notify/{type}/{id}/{message}', [CompaniesController::class, 'notify'])->name('company.notify');
Route::middleware('web', WelcomesNewUsers::class)->group(function () {
    Route::get('welcome/{user}', [MyWelcomeController::class, 'showWelcomeForm'])->name('welcome');
    Route::post('welcome/{user}', [MyWelcomeController::class, 'savePassword']);
});

Route::get('/health', function () {
    return response(204);
});

//AUTH
Route::middleware('web')->group(function () {
    Route::get('/login/google', [SocialController::class, 'googleRedirectToProvider'])->name('google.login');
    Route::get('/login/google/redirect', [SocialController::class, 'googleHandleProviderCallback']);
    Route::get('/login/facebook', [App\Http\Controllers\Auth\SocialController::class, 'facebookRedirectToProvider'])->name('facebook.login');
    Route::get('/login/facebook/redirect', [SocialController::class, 'facebookHandleProviderCallback']);
});

Route::middleware(['web', 'auth', 'impersonate', 'hasSubscription'])->group(function () {
    Route::get('/dashboard/{lang?}', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/home/{lang?}', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('home');

    Route::get('/auth/google', [App\Http\Controllers\GoogleCalendarController::class, 'redirectToGoogle'])->name('google.auth');
    Route::get('/google-callback', [App\Http\Controllers\GoogleCalendarController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('/logout/google', [App\Http\Controllers\GoogleCalendarController::class, 'logoutGoogle'])->name('google.logout');

    Route::resource('estabelecimentos.agenda', App\Http\Controllers\AgendaController::class)->only(['index', 'create', 'edit']);
    Route::resource('usuarios.agenda', App\Http\Controllers\UserAgendaController::class)->only(['index', 'create', 'edit']);
    Route::resource('estabelecimentos', App\Http\Controllers\EstablishmentController::class)->only(['index', 'create', 'edit']);

    Route::resource('templates', App\Http\Controllers\TemplateController::class);
    Route::delete('templates/{id}/destroyEvo', [App\Http\Controllers\TemplateController::class, 'destroyEvo'])
                    ->name('templates.destroyEvo');

    Route::resource('reminders', App\Http\Controllers\ReminderController::class);
    Route::delete('reminders/{id}/destroy', [App\Http\Controllers\ReminderController::class, 'destroy'])->name('reminders.destroy');

    Route::prefix('agenda')->group(function () {
        Route::get('/setup', [App\Http\Controllers\AgendaController::class, 'setup'])->name('agenda.setup');
    });

    Route::prefix('user-agenda')->group(function () {
        Route::get('/setup', [App\Http\Controllers\UserAgendaController::class, 'userSetup'])->name('user-agenda.setup');

        Route::get('disconnect-agenda', [UserAgendaController::class, 'disconnectUserGoogle'])
        ->name('user-agenda.disconnect-agenda');
    });

    Route::resource('kanban', 'App\Http\Controllers\KanbanController');

    Route::resource('imports', ImportContactController::class);
    Route::post('/importContact', [ImportContactController::class, "importContact"])->name('importContact');
    Route::get('/download-example', [ImportContactController::class, 'downloadExample'])->name('download.example');
    Route::get('/download-contacts', [ImportContactController::class, 'exportByChannel'])->name('download-contacts-by-channel');
    Route::get('kanban/{id}/lists', function ($kanbanId) {
        return view('kanban_lists.index', compact('kanbanId'));
    })->name('kanban_lists.index')->middleware('validateSubscription');

    Route::resource('campanhas', CampaignController::class)->names('campaigns');

    Route::name('admin.')->group(function () {
        Route::resource(config('settings.url_route_plural', 'companies'), 'App\Http\Controllers\CompaniesController', [
            'names' => [
                'index' => 'companies.index',
                'store' => 'companies.store',
                'edit' => 'companies.edit',
                'create' => 'companies.create',
                'destroy' => 'companies.destroy',
                'update' => 'companies.update',
                'show' => 'companies.show',
            ],
        ]);

        Route::resource('openai-model', App\Http\Controllers\OpenAIModelController::class);
        Route::resource('personalities', App\Http\Controllers\PersonalitieController::class)->except(['show']);

        Route::resource('niches', 'App\Http\Controllers\NichesController');

        //Other companies routes
        Route::get('removecompany/{company}', [App\Http\Controllers\CompaniesController::class, 'remove'])->name('company.remove');
        Route::get('/company/{company}/activate', [App\Http\Controllers\CompaniesController::class, 'activateCompany'])->name('company.activate');
        Route::put('companies_app_update/{company}', [App\Http\Controllers\CompaniesController::class, 'updateApps'])->name('company.updateApps');
        Route::get('companies/loginas/{company}', [App\Http\Controllers\CompaniesController::class, 'loginas'])->name('companies.loginas');
        Route::get('stopimpersonate', [App\Http\Controllers\CompaniesController::class, 'stopImpersonate'])->name('companies.stopImpersonate');
        Route::get('/share', [App\Http\Controllers\CompaniesController::class, 'share'])->name('share');

        Route::resource('settings', 'App\Http\Controllers\SettingsController');

        // Landing page settings
        Route::get('landing', [App\Http\Controllers\SettingsController::class, 'landing'])->name('landing');
        Route::controller(PostsController::class)->prefix('landing')->name('landing.')->group(function () {
            Route::get('posts/{type}', 'index')->name('posts');
            Route::get('posts/{type}/create', 'create')->name('posts.create');
            Route::post('posts/{type}', 'store')->name('posts.store');

            Route::get('posts/edit/{post}', 'edit')->name('posts.edit');
            Route::put('posts/{post}', 'update')->name('posts.update');
            Route::get('posts/del/{post}', 'destroy')->name('posts.delete');
        });

        //Apps
        Route::get('apps', [App\Http\Controllers\AppsController::class, 'index'])->name('apps.index');
        Route::get('company_apps', [App\Http\Controllers\AppsController::class, 'companyApps'])->name('apps.company');
        Route::get('appremove/{alias}', [App\Http\Controllers\AppsController::class, 'remove'])->name('apps.remove');
        Route::post('apps', [App\Http\Controllers\AppsController::class, 'store'])->name('apps.store');
        Route::put('company_apps_update', [App\Http\Controllers\AppsController::class, 'updateApps'])->name('owner.updateApps');
        Route::get('apps/update_plugin_via_file', [App\Http\Controllers\AppsController::class, 'store'])->name('apps.update_plugin_via_file');

        // Account
        Route::get('accounts', [AccountsController::class, 'index'])->name('accounts.index');

        // Support
        Route::resource('support', SupportController::class);
    });

    Route::resource('payments', PaymentController::class);
    Route::resource('plans', PlansController::class);
    #Route::resource('upload-media', MediaController::class);
    Route::resource('tags', TagController::class);
    Route::get('/integration', [IntegrationController::class, 'index'])->name('integration.index');
    Route::get('/integrations', [IntegrationsController::class, 'index'])->name('integrations.index');
    Route::resource('questions', QuestionController::class);
    Route::resource('objections', ObjectionsController::class);
    Route::resource('contacts', ContactsController::class);
    Route::resource('questions', QuestionController::class);
    Route::resource('objections', ObjectionsController::class);
    Route::get('/journeys-create', [FollowJourneyController::class, 'create'])->name('journeys.create');
    Route::get('/journeys-edit/{journeyId}', [FollowJourneyController::class, 'edit'])->name('journeys.edit');

    // Rota do PipeDrive
    Route::get('/integrationPipedrive', [PipedriveController::class, 'connection'])->name('pipedrive_connection.index');

    // Rotas de produto
    Route::get('products', [ProductController::class, 'index'])->name('products.index');

    Route::get('lost-reason-negotiation', [LostReasonNegotiationController::class, 'index'])->name('lost-reason-negotiation.index');

    Route::controller(PlansController::class)->group(function () {
        Route::get('/plan', 'current')->name('plans.current');
        Route::post('/subscribe/plan', 'subscribe')->name('plans.subscribe');
        Route::get('/subscribe/cancel', 'cancelStripeSubscription')->name('plans.cancel');
        Route::get('/subscribe/plan3d/{plan}/{user}', 'subscribe3dStripe')->name('plans.subscribe_3d_stripe');
        Route::post('/subscribe/update', 'adminupdate')->name('update.plan');
    });

    Route::get('/ia', [App\Http\Controllers\IaController::class, 'index'])->name('ia.index');
    Route::put('/ia', [App\Http\Controllers\IaController::class, 'update'])->name('ia.update');

    Route::get('payment-informations', [PaymentController::class, 'paymentInformations'])->withoutMiddleware('hasSubscription')->name('index.payment-informations');
    Route::post('payment-informations', [PaymentController::class, 'storePaymentInformations'])->withoutMiddleware('hasSubscription')->name('store.payment-informations');
    // Password update
    Route::get('password-update', [PasswordResetController::class, 'index'])->name('password-update.index');

    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding');
    Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');

    // Referral
    Route::get('referral', [ReferralController::class, 'index'])->name('referral.index');

    // ai training

    Route::get('/ai-training', [AITrainingController::class, 'index'])->name('ai-training.index');
    Route::post('/ai-training', [AITrainingController::class, 'store'])->name('ai-training.store');

    // Notificações de lemplates

    Route::get('/notifications-templates', [NotificationTemplatesController::class, 'index'])->name('notifications-templates.index');
    Route::get('/notifications-templates-create', [NotificationTemplatesController::class, 'create'])->name('notifications-templates.create');
    Route::get('/notifications-templates-edit/{id}', [NotificationTemplatesController::class, 'edit'])->name('notifications-templates.edit');
    Route::put('/notifications-templates/{id}', [NotificationTemplatesController::class, 'update'])->name('notifications-templates.update');

    Route::get('/leads-distribution', [LeadsDistributionController::class, 'index'])->name('leads-distribution.index');

    // Novas Rotas de Kanban:
    Route::get('/kanban-board', [KanbanBoardController::class, 'index'])->name('kanban-board.index');
    Route::get('/kanban-board-create', [KanbanBoardController::class, 'create'])->name('kanban-board.create');
    Route::get('/kanban-board-edit/{id}', [KanbanBoardController::class, 'edit'])->name('kanban-board.edit');

    Route::get('/kanban-column', [KanbanColumnController::class, 'index'])->name('kanban-column.index');
    Route::get('/kanban-column-create', [KanbanColumnController::class, 'create'])->name('kanban-column.create');
    Route::get('/kanban-column-edit/{id}', [KanbanColumnController::class, 'edit'])->name('kanban-column.edit');

    Route::get('/custom-fields', [ManageCustomFieldsController::class, 'index'] ) ->name('custom-fields.manage');
    Route::get('/custom-fields/create', [ManageCustomFieldsController::class, 'create'])->name('custom-fields.create');
    Route::get('/custom-fields/{id}/edit', [ManageCustomFieldsController::class, 'edit'])->name('custom-fields.edit');

    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
    // Rota de solicitar transferência
    Route::get('/request-transfer', [RequestTransferController::class, 'index'])->name('transfer-request.index');

    // Rota para Confirmar a transferência
    Route::get('/confirm-transfer', [ConfirmTransferController::class, 'index'])->name('confirm-request.index');
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');

    Route::get('apresentation', [ApresentationController::class, 'index'])->name('apresentation.index');
});

Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('facebook.auth');
Route::post('auth/facebook/fetch', [FacebookController::class, 'fetchFacebook'])->name('facebook.fetch');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback'])->name('facebook.callback');

Route::post('auth/instagram/fetch', [InstagramController::class, 'fetchInstagram'])->name('instagram.fetch');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/home-page', function () {
    return view('home-page.index');
})->name('home-page');

Route::get('/referral/{referral}', function ($referral) {
    return redirect()->route('register', ['ref' => $referral]);
})->name('referral');

Route::get('/integration/sync', [IntegrationController::class, 'syncClinicaRyka'])->name('integration.syncClinicaRyka');

Route::get('/integration/disconnect', [IntegrationController::class, 'disconnectClinicaRyka'])->name('integration.disconnectClinicaRyka');

Route::get('/integration/response-sync/{token}', [IntegrationController::class, 'responseSyncClinicaRyka'])
    ->middleware('verify.integration.jwt')
    ->name('integration.responseSyncClinicaRyka');

Route::get('/integration/response-disconnect/{token}', [IntegrationController::class, 'responseDisconnectClinicaRyka'])
    ->middleware('verify.integration.jwt')
    ->name('integration.responseDisconnectClinicaRyka');

Route::post('post-webhook-teste', function (Request $request) {
    Log::channel('queue-schedule-campaign-success')->info('cheguei o webhook -> ' . $request);

    return response()->json(['status' => 'logado']);
})
->withoutMiddleware([VerifyCsrfToken::class])
->middleware('verify.make.integration');
