<x-guest-layout>
    <x-authentication-card>
        
        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        @if (config('settings.show_demo_credentials',false))
        <div class="flex items-center justify-center mt-4  mb-8">

            <button onclick="document.getElementById('email').value='admin@example.com';document.getElementById('password').value='secret'; document.getElementById('loginform').submit()" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" />
                {{ __('Log in as admin') }}
            </button>
            @if (config('settings.enable_login_as_company',true))
                <button onclick="document.getElementById('email').value='owner@example.com';document.getElementById('password').value='secret'; document.getElementById('loginform').submit()" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" />
                    {{ __('Log in as company') }}
                </button>
            @endif
            @if (config('settings.enable_login_as_client',false))
                <button onclick="document.getElementById('email').value='client@example.com';document.getElementById('password').value='secret'; document.getElementById('loginform').submit()" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" />
                    {{ __('Log in as client') }}
                </button>
            @endif
            
        </div>
        @endif

        @if (config('settings.enable_login_as_company',true))
            @include('auth.social')
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginform" >
            @csrf
             <x-slot name="logo">
                <x-authentication-card-logo />
            </x-slot>
            <div>
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ml-2 text-sm text-white">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-white hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-button class="ml-4">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>    
        
        <x-slot name="links">
            @if (Route::has('register'))
                <div class="ml-2">
                    {!! __(' :terms_of_service e :privacy_policy', [
                            'terms_of_service' => '<a target="_blank" href="'.route('terms').'" class="underline text-sm text-white hover:text-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Terms of Service').'</a>',
                            'privacy_policy' => '<a target="_blank" href="'.route('privacy-policy').'" class="underline text-sm text-white hover:text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Privacy Policy').'</a>',
                    ]) !!}
                </div>
                <div class="mt-6 text-center">
                    <p class="text-sm text-white">
                        {{ __('Ainda não tem uma conta?') }}
                    </p>
                    <a href="{{ route('register') }}"
                       class="mt-2 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        {{ __('Registre-se') }}
                    </a>
                </div>
            @endif
        </x-slot>

       
    </x-authentication-card>
    
</x-guest-layout>

