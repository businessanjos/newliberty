<?php

namespace App\Providers;

use Akaunting\Module\Facade as Module;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Gate::define('viewPulse', function () {
            return auth()->user()->hasRole('admin');
        });


        if(env('APP_ENV') == "production" || !env('APP_DEBUG')) {
            $this->app['request']->server->set('HTTPS', true);
        }

        Schema::defaultStringLength(191);
        try {
            $settings = [];

            //Set the list of added modules
            $modules = [];
            foreach (Module::all() as $key => $module) {
                array_push($modules, $module->get('alias'));

            }
            $settings['modules'] = $modules;

            $moneyList = [];
            $rawMoney = config('money');
            foreach ($rawMoney as $key => $value) {
                $moneyList[$key] = $value['name'].' - '.$value['symbol'].' - '.$key;
            }

            //Setup for money list
            config(['config.env.2' => [
                'name' => 'Localization',
                'slug' => 'localizatino',
                'icon' => 'ni ni-world-2',
                'fields' => [
                    ['title' => 'Idioma padrão', 'help' => 'Se você fizer alterações, certifique-se primeiro de ter adicionado o novo idioma em Traduções e de ter feito as traduções.', 'key' => 'APP_LOCALE', 'value' => 'en', 'ftype' => 'select', 'data' => config('languages')],
                    ['title' => 'Lista de idiomas disponíveis na página inicial', 'help' => 'Defina uma lista de códigos curtos de idioma e o nome. Se apenas um idioma estiver listado, o seletor de idioma não aparecerá', 'key' => 'FRONT_LANGUAGES', 'value' => 'EN,English,FR,French'],
                    ['title' => 'Fuso horário', 'key' => 'TIME_ZONE', 'value' => 'Europe/Berlin', 'ftype' => 'select', 'data' => config('timezones')],
                    ['title' => 'Moeda padrão', 'key' => 'CASHIER_CURRENCY', 'value' => 'usd', 'ftype' => 'select', 'data' => $moneyList],
                    ['title' => 'Conversão de moeda', 'help' => 'Algumas moedas necessitam que este campo esteja desmarcado. Por padrão, deve ser selecionado', 'key' => 'DO_CONVERTION', 'value' => 'true', 'ftype' => 'bool'],
                    ['title' => 'Formato de hora', 'key' => 'TIME_FORMAT', 'value' => 'AM/PM', 'ftype' => 'select', 'data' => ['AM/PM' => 'AM/PM', '24hours ' => '24 Hours']],
                    ['title' => 'Exibição de data e hora', 'key' => 'DATETIME_DISPLAY_FORMAT', 'value' => 'd M Y h:i A'],
                    ['title' => 'Formato de exibição do horário de trabalho', 'help' => "Para 24h use 'E HH:mm' e para AM/PM use 'E h:mm a'", 'key' => 'DATETIME_WORKING_HOURS_DISPLAY_FORMAT_NEW', 'value' => 'E HH:mm'],
                    ['title' => 'Código de país do telefone padrão', 'help' => '2 caracteres - formato ISO 3166-1 alfa-2', 'key' => 'DEFAULT_COUNTRY', 'value' => 'US'],
                ],
            ]]);

            //Setup subscribe methods
            $subscriptionsModules = [];
            $subscriptionsModules['Stripe'] = 'Stripe'; // Stripe is default
            $subscriptionsModules['Local'] = 'Local bank transfers'; // Stripe is default

            //Templates
            $templatesModules = [];
            $templatesModules['defaulttemplate'] = __('Default template');

            //Modules with dashboard info
            $modulesWithDashboardInfo = [];

            foreach (Module::all() as $key => $module) {
                if ($module->get('isSubscriptionModule')) {
                    $subscriptionsModules[$module->get('name')] = $module->get('name');
                }
                if ($module->get('isTemplateModule')) {
                    $templatesModules[$module->get('alias')] = $module->get('name');
                }
                if ($module->get('hasDashboardInfo')) {
                    array_push($modulesWithDashboardInfo, $module->get('alias'));
                }
            }
            config(['config.env.1.fields.0.data' => $subscriptionsModules]);
            //config(['config.env.0.fields.7.data' => $templatesModules]);
            $settings['modulesWithDashboardInfo'] = $modulesWithDashboardInfo;

            config([
                'global' => $settings,
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
