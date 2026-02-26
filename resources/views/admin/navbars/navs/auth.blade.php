<!-- Top navbar -->
<nav class="navbar navbar-top navbar-expand-md mobile-hidden" id="navbar-main">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="h4 mb-0 text-uppercase d-none d-lg-inline-block">@yield('admin_title')</a>

        <!-- Form -->
        <form method="GET" class="navbar-search navbar-search-dark form-inline mr-3 d-none d-md-flex ml-lg-auto">

        </form>

        <ul class="navbar-nav align-items-center d-none d-md-flex">
            <!-- If user is owner or staff, show go to store-->
            @if (auth()->user()->hasRole('owner') || auth()->user()->hasRole('staff'))
                @if (auth()->user()->hasRole('owner'))
                    <?php $urlToVendor = auth()->user()->companies()->get()->first()->getLinkAttribute(); ?>
                @endif
                @if (auth()->user()->hasRole('staff'))
                    <?php $urlToVendor = auth()->user()->company->getLinkAttribute(); ?>
                @endif
                @if (config('settings.show_company_page', true))
                    <a href="{{ $urlToVendor }}" target="_blank" class="nav-link" role="button">
                        <i class="ni ni-shop"></i>
                        <span class="nav-link-inner--text bold">{{ __(config('settings.vendor_entity_name')) }}</span>
                    </a>
                @endif
            @endif
            <!-- End owner and staf -->
            <?php
            $availableLanguagesENV = config('settings.front_languages');
            $exploded = explode(',', $availableLanguagesENV);
            $availableLanguages = [];
            for ($i = 0; $i < count($exploded); $i += 2) {
                $availableLanguages[$exploded[$i]] = $exploded[$i + 1];
            }
            $locale = isset($locale) ? $locale : (Cookie::get('lang') ? Cookie::get('lang') : config('settings.app_locale'));
            ?>
            @php
                $user = auth()->user();
                use App\Services\Plan\PlanLimitService;

                $usage = PlanLimitService::getUsage('contacts');
            @endphp
            @if($usage['percentage'] >= 80)
                <a href="{{ route('admin.accounts.index') }}"
                class="btn btn-sm btn-{{ $usage['status'] }} d-flex align-items-center">
                    <i class="ni ni-chart-bar-32 mr-1"></i>
                    <span>
                        {{ $usage['message'] }}.
                        @if(!$usage['can_create'])
                            Limite atingido.
                        @endif
                        <span class="border-bottom">Atualizar plano</span>
                    </span>
                </a>
            @endif

            @if (!$user->hasRole('admin') && $user->hasRole('owner'))
                @php
                    $trialEndsAt = $user->created_at->addDays(env('TRIAL_PERIOD_DAYS', 30));
                    $subscription = $user->subscription;
                    $isTrialPeriod = $subscription && !$subscription->isExpired() ? false : now()->lessThanOrEqualTo($trialEndsAt);
                    $company = $user->company;
                @endphp
                @if ($isTrialPeriod && !$company->referral_id || $company->referral_id == 28 )
                    {{-- Período de trial --}}
                    <a href="{{ route('admin.accounts.index') }}" class="btn btn-sm btn-danger d-flex align-items-center">
                        <i class="ni ni-support-16 mr-1"></i>
                        <span>Seu período de teste acaba em <strong>{{ now()->startOfDay()->diffInDays($trialEndsAt->endOfDay()) - 1 }}</strong> dias. A cobrança automática será feita após isso. <span class="border-bottom">Saber Mais.</span></span>
                    </a>
                @else
                    @if ($subscription && $subscription->isExpired() && !$company->referral_id)
                        {{-- Assinatura expirada --}}
                        <a href="{{ route('admin.accounts.index') }}" class="btn btn-sm btn-danger d-flex align-items-center">
                            <i class="ni ni-support-16 mr-1"></i>
                            <span>Sua assinatura expirou. Clique aqui para continuar.</span>
                        </a>
                    @endif
                @endif
            @endif

            @livewire('appointment-notifications')

            @if (auth()->user()->hasRole('owner') || auth()->user()->hasRole('staff'))
                <a class="nav-link pr-0"
                    href="https://wa.me/5543988698606?text=Olá gostaria de falar com !" target="_blank">
                    <div class="media align-items-center">
                        <span title="Suporte!"
                                style="font-size: 1rem;
                                display: inline-flex;
                                width: 48px;
                                height: 48px;
                                color: #fff;
                                border-radius: 50%;
                                align-items: center;
                                justify-content: center;">
                            <i class="fa-brands fa-whatsapp fa-2xl" id="zap-icon"></i>
                        </span>
                    </div>
                </a>
            @endif

            <li class="nav-item dropdown">
                <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">

                            <img id="profile-image-nav" alt="..."
                                src="{{ Storage::disk('s3')->url('uploads/profile.png') }}">
                        </span>
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span class="mb-0 text-sm  font-weight-bold">{{ session()->get('impersonate') ? \App\Models\User::find(session()->get('impersonate'))->name : auth()->user()->name }}</span>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ __('Welcome!') }}</h6>
                    </div>
                    <a href="{{ route('profile.show') }}" class="dropdown-item">
                        <i class="ni ni-single-02"></i>
                        <span>{{ __('My profile') }}</span>
                    </a>
                    <a href="{{ route('password-update.index') }}" class="dropdown-item">
                        <i class="ni ni-lock-circle-open"></i>
                        <span>Alterar Senha</span>
                    </a>

                    <a href="{{ route('agent.index') }}" class="dropdown-item">
                        <i class="ni ni-single-02"></i>
                        <span>Usuários</span>
                    </a>
                    @if (auth()->user()->hasRole('owner'))
                        <a href="{{ route('admin.accounts.index') }}" class="dropdown-item">
                            <i class="ni ni-money-coins"></i>
                            <span>Minha Conta</span>
                        </a>
                    @endif
                    <a href="{{ route('referral.index') }}" class="dropdown-item">
                        <i class="ni ni-favourite-28"></i>
                        <span>Indicações</span>
                    </a>
                    @if (auth()->user()->hasRole('staff'))
                    <a href="{{ route('user-agenda.setup') }}" class="dropdown-item">
                        <i class="ni ni-calendar-grid-58"></i>
                        <span>Agenda</span>
                    </a>
                    @endif
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i>
                        <span>{{ __('Logout') }}</span>
                    </a>
                </div>
            </li>
        </ul>

    </div>

</nav>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const html = document.documentElement;
        const themeToggleBtn = document.getElementById('theme-toggle-desktop');
        const themeIcon = document.getElementById('theme-icon-desktop');

        const setTheme = (theme) => {
            html.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            themeIcon.classList.remove('fa-moon', 'fa-sun');
            themeIcon.classList.add(theme === 'dark' ? 'fa-sun' : 'fa-moon');
        };

        // Inicialização
        const savedTheme = localStorage.getItem('theme') || 'dark';
        setTheme(savedTheme);

        // Alternar tema ao clicar
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        });
    });
</script>
@endpush
