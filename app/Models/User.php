<?php

namespace App\Models;

use Akaunting\Module\Facade as Module;
use App\Helpers\AsaasHelper;
use App\Notifications\CustomResetPassword;
use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Session;
use Laravel\Cashier\Billable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\WelcomeNotification\ReceivesWelcomeNotification;
use Log;

class User extends Authenticatable
{
    use Billable;
    use HasApiTokens;
    use HasConfig;
    use HasFactory;
    use HasProfilePhoto;
    use HasRoles;
    use Notifiable;
    use ReceivesWelcomeNotification;
    use TwoFactorAuthenticatable;

    protected $modelName = "App\Models\User";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'ai_config',
        'address',
        'phone',
        'zip_code',
        'city',
        'state',
        'country',
        'district',
        'complement',
        'number',
        'type_of_person',
        'document',
        'phone',
        'rg',
        'ie',
        'external_customer_id',
        'created_at',
        'manager',
        'google_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    public function company()
    {
        if ($this->hasRole('owner')) {
            return $this->hasOne(Company::class);
        } else {
            //staff
            return $this->hasOne(Company::class, 'id', 'company_id');
        }
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    protected static function booted(): void
    {
        static::updated(function ($user) {
            app(AsaasHelper::class)->updateCustomer($user);
        });
    }

    public function plan()
    {
        return $this->hasOne(\App\Models\Plans::class, 'id', 'plan_id');
    }

    public function mplanid()
    {
        return $this->plan_id ? $this->plan_id : intval(config('settings.free_pricing_id'));
    }

    public function getExtraMenus()
    {
        $menus = [];
        if ($this->hasRole('admin')) {
            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('adminmenus'))) {
                    foreach ($module->get('adminmenus') as $key => $menu) {
                        $menu['alias'] = $module->get('alias');
                        if (isset($menu['onlyin'])) {
                            if (config('app.' . $menu['onlyin'])) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }

                $availableApps = config('settings.apps_available', '');
                //If empty string, all apps allowed, if not filter the apps
                if ($availableApps != '') {
                    $availableApps = explode(',', $availableApps);
                    $menus = array_filter($menus, function ($menu) use ($availableApps) {
                        return in_array($menu['alias'], $availableApps);
                    });
                }
            }
        } elseif ($this->hasRole('client')) {
            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('clientmenus'))) {
                    foreach ($module->get('clientmenus') as $key => $menu) {
                        if (isset($menu['onlyin'])) {
                            if (config('app.' . $menu['onlyin'])) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }
            }
        } elseif ($this->hasRole('owner')) {
            $allowedPluginsPerPlan = auth()->user()->company ? auth()->user()->company->getPlanAttribute()['allowedPluginsPerPlan'] : null;
            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('ownermenus')) && ($module->get('alwayson') || $allowedPluginsPerPlan == null || in_array($module->get('alias'), $allowedPluginsPerPlan))) {
                    foreach ($module->get('ownermenus') as $key => $menu) {

                        if(isset($menu['id']) && ($menu['id'] == "whatsapp" || $menu['id'] == "assistant" ) && session('company_id') == env('META_COMPANY')){
                            continue;
                        }

                        if(isset($menu['id']) && ($menu['id'] == "whatsapp_meta" || $menu['id'] == "assistant")
                            && session('company_id') != env('META_COMPANY')
                            && session('company_id') != 11 && session('company_id') != 28 && session('company_id') != 314
                            && session('company_id') != 354 && session('company_id') !=353 && session('company_id') !=52
                            && session('company_id') != 218 && session('company_id') != 81 && session('company_id') != 114
                            && session('company_id') != 19 && session('company_id') != 49 && session('company_id') != 125){
                            continue;
                        }

                        if(isset($menu['id']) && ( $menu['id'] == "campanhas" ) && session('company_id') != env('META_COMPANY') && session('company_id') != 11 && session('company_id') != 28 && session('company_id') != 81 && session('company_id') != 354 && session('company_id') !=353 && session('company_id') !=52 && session('company_id') !=218  && session('company_id') != 4 && session('company_id') != 377 && session('company_id') != 40 && session('company_id') != 13){
                            continue;
                        }

                        // if(isset($menu['id']) && ($menu['id'] == "kanbanDinamicMenu") && session('company_id') != env('KANBAN_DINAMIC')){
                        //     continue;
                        // }

                        $niche = Company::with('niche')
                            ->where('id', session('company_id'))
                            ->first()
                            ->niche
                            ->name;

                        if (isset($menu['id']) && $menu['id'] == "agendaSetup" && $niche == "Automotivo" ) {
                           continue;
                        }

                         if (isset($menu['id']) && $menu['id'] == "agendaAutomotive" && $niche != "Automotivo" ) {
                           continue;
                        }


                        // // Para ocultar o menu Clinica Ryka
                        // $excludedCompanies = [52, 14, 12, 114];

                        // if (isset($menu['id']) && $menu['id'] == "integration" && !in_array(session('company_id'), $excludedCompanies)) {
                        //     continue;
                        // }

                        if (isset($menu['id']) && $menu['id'] == 'assistant') {
                            if (auth()->user()->company->getAssistant()) {
                                $menu['params'] = auth()->user()->company->getAssistant()->id;
                                $menu['route'] = 'ia.index';
                            }
                        }

                        if (isset($menu['onlyin'])) {
                            if (config('app.' . $menu['onlyin'])) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }
            }
        } elseif ($this->hasRole('staff')) {
            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('staffmenus'))) {
                    foreach ($module->get('staffmenus') as $key => $menu) {
                    if(isset($menu['manager_only']) && $menu['manager_only'] && !$this->manager){
                        continue;
                    }
                        array_push($menus, $menu);
                    }
                }
            }
        } elseif ($this->hasRole('support')) {
            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('supportmenus'))) {
                    foreach ($module->get('supportmenus') as $key => $menu) {
                        array_push($menus, $menu);
                    }
                }
            }
        }

        return $menus;
    }

    public function setImpersonating($id)
    {
        Session::put('impersonate', $id);
    }

    public function stopImpersonating()
    {
        Session::forget('impersonate');
    }

    public function isImpersonating()
    {
        return Session::has('impersonate');
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function agenda()
    {
        return $this->hasOne(UserAgenda::class);
    }

    public function requestTransfer()
    {
        return $this->hasOne(RequestTransfer::class);
    }
}
