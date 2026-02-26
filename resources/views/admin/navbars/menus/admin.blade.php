<ul class="navbar-nav" >
    <li class="nav-item">
        <a class="extra nav-link @if (Route::currentRouteName() == 'dashboard') active @endif"
            href="{{ route('dashboard') }}">
            <i class="bi bi-columns-gap"></i>
            <span class="nav-link-text">
                {{ __('Dashboard') }}
            </span>
        </a>
    </li>
    @if (config('settings.admin_companies_enabled',true))
        <li class="nav-item">
            <a class="nav-link @if (Route::currentRouteName() == 'admin.companies.index') active @endif"
                href="{{ route('admin.companies.index') }}">
                <i class="ni ni-shop "></i> 
                <span class="nav-link-text">
                    {{ __('Empresas') }}
                </span>
            </a>
        </li>
    @endif

    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'kanban_lists.index') active @endif" href="{{ route('kanban_lists.index', 1) }}">
            <i class="ni ni-ungroup "></i> 
                <span class="nav-link-text">
                    {{ __('Kanban') }}
                </span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.personalities.index') active @endif" href="{{ route('admin.personalities.index') }}">
            <i class="ni ni-satisfied "></i> 
            <span class="nav-link-text">
                {{ __('Personalidades') }}
            </span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.niches.index') active @endif" href="{{ route('admin.niches.index') }}">
            <i class="ni ni-support-16 "></i> 
            <span class="nav-link-text">
                {{ __('Nichos') }}
            </span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.support.index') active @endif" href="{{ route('admin.support.index') }}">
            <i class="ni ni-circle-08 "></i> 
            <span class="nav-link-text">
                {{ __('Suporte (CS)') }}
            </span>
        </a>
    </li>

    @include('admin.navbars.menus.extra')

    {{-- <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.landing') active @endif" href="{{ route('admin.landing') }}">
            <i class="ni ni-html5 "></i> {{ __('Página inicial') }}
        </a>
    </li> --}}
    @if (config('settings.pricing_enabled',true))
        <li class="nav-item ">
            <a class="nav-link @if (Route::currentRouteName() == 'plans.index') active @endif"
                href="{{ route('plans.index')}}">
                <i class="ni ni-credit-card"></i> 
                <span class="nav-link-text">
                    {{ __('Planos') }}
                </span>
            </a>
        </li>
    @endif

    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.openai-model.index') active @endif"
            href="{{ route('admin.openai-model.index')}}">
            <i class="ni ni-spaceship"></i> 
            <span class="nav-link-text">
                Modelos
            </span>
            
        </a>
    </li>

    {{-- <li class="nav-item ">
        <a class="nav-link " target="_blank"
            href="{{ url('/tools/languages')."/".strtolower(config('settings.app_locale','en'))."/translations" }}">
            <i class="ni ni-world "></i> {{ __('Traduções') }}
        </a>
    </li> --}}

    {{-- <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.settings.index') active @endif"
            href="{{ route('admin.settings.index')}}">
            <i class="ni ni-settings text-black"></i> {{ __('Configurações do site') }}
        </a>
    </li> --}}
</ul>
