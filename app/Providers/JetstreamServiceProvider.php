<?php

namespace App\Providers;

use App\Actions\Jetstream\DeleteUser;
use App\Models\CompanyNiche;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Laravel\Jetstream\Jetstream;

class JetstreamServiceProvider extends ServiceProvider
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
        $this->configurePermissions();

        Fortify::registerView(function () {
            $niches = CompanyNiche::select('id','name')->orderBy('name')->get();
            $referral_code = request()->get('ref');

            if(env('APP_ENV') != "production" && !env('APP_DEBUG')) {
                return redirect(route('login'));
            }

            return view('auth.register', ['niches' => $niches, 'referral_code' => $referral_code]);
        });

        Jetstream::deleteUsersUsing(DeleteUser::class);
    }

    /**
     * Configure the permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            /*'create',
            'read',
            'update',
            'delete',*/
        ]);
    }
}
