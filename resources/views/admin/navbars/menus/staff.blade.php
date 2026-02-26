<ul class="navbar-nav">
    <li class="nav-item">
        <a class="extra nav-link" href="{{ route('home') }}">
            <i class="ni ni-tv-2 "></i>
            <span class="nav-link-text">
                {{ __('Dashboard') }}
            </span>
        </a>
    </li>
    @foreach (auth()->user()->getExtraMenus() as $menu)
        @if (isset($menu['isGroup']) && $menu['isGroup'])
            <a class="extra nav-link" href="#navbar-{{ $menu['id'] }}" data-toggle="collapse" role="button"
                aria-expanded="false" aria-controls="navbar-{{ $menu['id'] }}">
                <i class="{{ $menu['icon'] }}"></i>
                <span class="nav-link-text">{{ __($menu['name']) }}</span>
            </a>
            <div class="collapse" id="navbar-{{ $menu['id'] }}" style="">
                <ul class="nav nav-sm flex-column">
                    @foreach ($menu['menus'] as $submenu)
                        @if (!($submenu['manager_only'] ?? false) || auth()->user()->manager == 1)
                            <li class="nav-item">
                                <a class="extra nav-link @if (Route::currentRouteName() == $submenu['route']) active @endif"
                                    href="{{ route($submenu['route'], isset($submenu['params']) ? $submenu['params'] : []) }}">
                                    <i class="{{ $submenu['icon'] }}"></i>
                                    <span class="nav-link-text">
                                        {{ __($submenu['name']) }}
                                    </span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @elseif ($menu['route'] != 'staff.index')
            <li class="nav-item">
                <a class="nav-link" href="{{ route($menu['route'], isset($menu['params']) ? $menu['params'] : []) }}">
                    <i class="{{ $menu['icon'] }}"></i>
                    <span class="nav-link-text">
                        {{ __($menu['name']) }}
                    </span>
                </a>
            </li>
        @endif
    @endforeach
    @if (auth()->user()->manager == 0)
        <li class="nav-item">
            <a class="nav-link" href="{{ route('transfer-request.index') }}">
                <i class="bi bi-arrow-right"></i>
                <span class="nav-link-text">
                    Solicitar Transferência
                </span>
            </a>
        </li>
    @endif
    @if (auth()->user()->manager == 1)
        <li class="nav-item">
            <a class="nav-link" href="{{ route('leads-distribution.index') }}">
                <i class="bi bi-arrow-repeat"></i>
                <span class="nav-link-text">
                    Distribuição de leads
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('confirm-request.index') }}">
                <i class="bi bi-check-circle-fill"></i>
                <span class="nav-link-text">
                    Confirma Transferência
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('ai-training.index') }}">
                <i class="bi bi-robot"></i>
                <span class="nav-link-text">
                    IAssistente
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('follow-up-rule.create') }}">
                <i class="ni ni-spaceship"></i>
                <span class="nav-link-text">
                    Follow Journey
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('tags.index') }}">
                <i class="ni ni-tag"></i>
                <span class="nav-link-text">
                    Etiquetas
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('integrations.index') }}">
                <i class="bi bi-plugin"></i>
                <span class="nav-link-text">
                    Integrações
                </span>
            </a>
        </li>
    @endif

</ul>
