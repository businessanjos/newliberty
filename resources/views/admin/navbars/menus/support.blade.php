<ul class="navbar-nav" >
   
    <li class="nav-item">
        <a class="extra nav-link @if (Route::currentRouteName() == 'dashboard') active @endif"
            href="{{ route('dashboard') }}">
            <i class="ni ni-tv-2"></i> 
            <span class="nav-link-text">{{ __('Dashboard') }}
            </span>
        </a>
    </li>
    @if (config('settings.admin_companies_enabled',true))
        <li class="nav-item">
            <a class="nav-link @if (Route::currentRouteName() == 'admin.companies.index') active @endif"
                href="{{ route('admin.companies.index') }}">
                <i class="ni ni-shop "></i> {{ __('Empresas') }}
            </a>
        </li>
    @endif
    {{-- @foreach (auth()->user()->getExtraMenus() as $menu)
    @if ($menu['route']!="support.index")
        <li class="nav-item">
            <a class="nav-link" href="{{ route($menu['route'],isset($menu['params'])?$menu['params']:[]) }}">
                <i class="{{ $menu['icon'] }}"></i> {{ __($menu['name']) }}
            </a>
        </li>
    @endif
            
    @endforeach --}}

</ul>
