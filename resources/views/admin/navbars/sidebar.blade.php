@if (in_array(config('app.locale'), ['ar', 'he', 'fa', 'ur']))
<nav class="navbar navbar-vertical fixed-right navbar-expand-md navbar-light bg-white justify-content-between" id="sidenav-main">
@else
<nav class="navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white justify-content-between" 
style=""
 id="sidenav-main">
@endif

<div class="flex-grow-1 d-flex flex-column justify-content-between mobile-hidden " >
    <!-- Conteúdo principal da sidebar -->
   
        <!-- Toggler (MOBILE) -->
        <button class="navbar-toggler col-1 d-md-none " type="button" data-toggle="collapse"
            data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="fa-solid fa-bars" style="color: #bdbdbd;"></i>
        </button>

        <!-- Brand desktop -->
        <div class="d-flex justify-content-start align-items-center mobile-hidden mt-3 mb-3">
            <a class="navbar-brand p-0" href="/">
                <img src="{{ Storage::disk('s3')->url('uploads/companies/UPhhaQNlMjqo2Y8wBtue2qFqBg0wUd2AumNxDDuq.png') }}"
                    class="logo-img" alt="Logo" style="max-height: 1.5rem;">
            </a>
            <div class="ml-2 d-flex flex-column align-items-start">
                <h3 class="m-0">Liberty</h3>
                <h5 class="m-0 text-muted">Sistema de Gestão</h5>
            </div>
        </div>
 
        <!-- User (MOBILE) -->
        <ul class="d-flex flex-wrap d-flex nav d-md-none justify-content-end ">
            
            <!-- Botão alternar tema mobile -->
            <span id="theme-toggle-mobile" class="btn-chats ml-2 mr-2 align-content-center align-items-center">
                <i id="theme-icon-mobile" class="fas fa-moon fa-2xl" style="cursor: pointer;" title="Alternar tema"></i>
            </span>

            <li class="d-flex nav-item dropdown align-content-center align-items-center">
                @if (auth()->user()->hasRole('owner') || auth()->user()->hasRole('staff'))
                    <a href="https://wa.me/5543988698606?text=Olá gostaria de falar com !" target="_blank">
                        <div class="media align-items-center">
                            <span title="Suporte!"
                                style="font-size: 1rem; display: inline-flex; width: 48px; height: 48px; color: #fff; border-radius: 50%; align-items: center; justify-content: center;">
                               
                                <i class="fa-brands fa-whatsapp fa-2xl" id="zap-icon"></i>
                            </span>
                        </div>
                    </a>
                @endif
            </li>

            <a class="navbar-brand {{ auth()->user()->hasRole('admin') ? 'col-4' : 'col-3' }} col-md-12 desktop-hidden d-flex justify-content-center" href="/">
                <img src="{{ Storage::disk('s3')->url('uploads/companies/UPhhaQNlMjqo2Y8wBtue2qFqBg0wUd2AumNxDDuq.png') }}"
                    alt="Logo"
                    style="max-height: 5rem;">
            </a>

            @livewire('appointment-notifications')

            <li class="d-flex nav-item dropdown align-content-center align-items-center">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="..." src="{{ Storage::disk('s3')->url('uploads/profile.png') }}">
                        </span>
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
                        <i class="ni ni-single-02"></i>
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
        
        <!-- Collapse Sidebar Content -->
        <div class="navbar-collapse no-animation " id="sidenav-collapse-main">
        <!-- Collapse header -->
        <div class="navbar-collapse-header d-md-none">
            <div class="row">
                <div class="col-6 collapse-brand">
                    <a href="{{ route('dashboard') }}">
                        {{-- <img src="{{ config('global.site_logo') }}"> --}}
                    </a>
                </div>
                <div class="col-6 collapse-close">
                   <button type="button" class="navbar-toggler" data-toggle="collapse"
                            data-target="#sidenav-collapse-main" aria-controls="sidenav-main"
                            aria-expanded="false" aria-label="Toggle sidenav">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Navigation -->
        @if (Auth::user()->isImpersonating())
            <ul class="navbar-nav " >
                <li class="nav-item">
                    <a class="nav-link active-pro" href="{{ route('admin.companies.stopImpersonate') }}">
                        <i class="ni ni-button-power text-red"></i>
                        <span class="nav-link-text">{{ __('Back to your account') }}</span>
                    </a>
                </li>
            </ul>
        @endif

        @if (auth()->user()->hasRole('admin'))
            @include('admin.navbars.menus.admin')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('owner'))
            @include('admin.navbars.menus.owner')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('staff'))
            @include('admin.navbars.menus.staff')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('support'))
            @include('admin.navbars.menus.support')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('client'))
            @include('admin.navbars.menus.client')
        @else
            <span></span>
        @endif

        
        <!-- Heading -->
        @if (auth()->user()->hasRole('admin'))
            

            
            <div id="update_notification" style="display:none;" class="alert alert-info">
                <button type="button" style="margin-left: 20px" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="uptodate_notification" style="display:none;" class="alert alert-success">
                <button type="button" style="margin-left: 20px" class="close" data-dismiss="alert"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif


    </div>

    <!-- BOTÕES NO FINAL DO SIDEBAR -->
    <div class="d-flex flex-row align-items-center justify-content-start gap-2  mb-3 mobile-hidden"
        style="position: absolute; bottom: 0; left: 0; right: 0;" id="custom-sidebar-bottom">
        <!-- Botão de colapso -->
        <span class="bg-transparent border-0" id="collapse-sidebar"
            class="w-9 h-9 flex items-center justify-center cursor-pointer ">
            <i class="fa-solid fa-mattress-pillow" id="collapse-icon-custom" ></i>
        </span>

        <!-- Botão alternar tema -->
        <span id="theme-toggle-desktop" class="btn-chats ">
            <i id="theme-icon-desktop" class="fas fa-moon " style="cursor: pointer;" title="Alternar tema"></i>
        </span>
    </div>
</div>

<div class="container-fluid row align-items-center desktop-hidden" >
    <!-- Conteúdo principal da sidebar -->
   
        <!-- Toggler (MOBILE) -->
        
        <ul class="d-flex flex-wrap nav d-md-none justify-content-end " >
            <button class="btn-chats ml-2 mr-2 align-content-center align-items-center " type="button" data-toggle="collapse"
                data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="fa-solid fa-bars" style="color: #bdbdbd;"></i>
            </button>
            <!-- Brand desktop -->
            <div class="d-flex justify-content-start align-items-center mobile-hidden mt-3 mb-3">
                <a class="navbar-brand p-0" href="/">
                    <img src="{{ Storage::disk('s3')->url('uploads/companies/UPhhaQNlMjqo2Y8wBtue2qFqBg0wUd2AumNxDDuq.png') }}"
                        class="logo-img" alt="Logo" style="max-height: 1.5rem;">
                </a>
                <div class="ml-2 d-flex flex-column align-items-start">
                    <h3 class="m-0">Liberty</h3>
                    <h5 class="m-0 text-muted">Sistema de Gestão</h5>
                </div>
            </div>
 
            
            

            <!-- Botão alternar tema mobile -->
            <span id="theme-toggle-mobile" class="btn-chats ml-2 mr-2 align-content-center align-items-center">
                <i id="theme-icon" class="fas fa-moon fa-2xl" style="cursor: pointer;" title="Alternar tema"></i>
            </span>

            <li class="d-flex nav-item dropdown align-content-center align-items-center">
                @if (auth()->user()->hasRole('owner') || auth()->user()->hasRole('staff'))
                    <a href="https://wa.me/5543988698606?text=Olá gostaria de falar com !" target="_blank">
                        <div class="media align-items-center">
                            <span title="Suporte!"
                                style="font-size: 1rem; display: inline-flex; width: 48px; height: 48px; color: #fff; border-radius: 50%; align-items: center; justify-content: center;">
                               
                                <i class="fa-brands fa-whatsapp fa-2xl" id="zap-icon"></i>
                            </span>
                        </div>
                    </a>
                @endif
            </li>

            <a class="navbar-brand {{ auth()->user()->hasRole('admin') ? 'col-4' : 'col-3' }} col-md-12 desktop-hidden d-flex justify-content-center" href="/">
                <img src="{{ Storage::disk('s3')->url('uploads/companies/UPhhaQNlMjqo2Y8wBtue2qFqBg0wUd2AumNxDDuq.png') }}"
                    alt="Logo"
                    style="max-height: 5rem;">
            </a>

            @livewire('appointment-notifications')

            <li class="d-flex nav-item dropdown align-content-center align-items-center" style="margin-right: -17px;">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="..." src="{{ Storage::disk('s3')->url('uploads/profile.png') }}">
                        </span>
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
                        <i class="ni ni-single-02"></i>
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
        
        <!-- Collapse Sidebar Content -->
        <div class="navbar-collapse no-animation" id="sidenav-collapse-main">
        <!-- Collapse header -->
        <div class="navbar-collapse-header d-md-none">
            <div class="row">
                <div class="col-6 collapse-brand">
                    <a href="{{ route('dashboard') }}">
                        {{-- <img src="{{ config('global.site_logo') }}"> --}}
                    </a>
                </div>
                <div class="col-6 collapse-close">
                   <button type="button" class="navbar-toggler" data-toggle="collapse"
                            data-target="#sidenav-collapse-main" aria-controls="sidenav-main"
                            aria-expanded="false" aria-label="Toggle sidenav">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Navigation -->
        @if (Auth::user()->isImpersonating())
            <ul class="navbar-nav " >
                <li class="nav-item">
                    <a class="nav-link active-pro" href="{{ route('admin.companies.stopImpersonate') }}">
                        <i class="ni ni-button-power text-red"></i>
                        <span class="nav-link-text">{{ __('Back to your account') }}</span>
                    </a>
                </li>
            </ul>
        @endif

        @if (auth()->user()->hasRole('admin'))
            @include('admin.navbars.menus.admin')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('owner'))
            @include('admin.navbars.menus.owner')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('staff'))
            @include('admin.navbars.menus.staff')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('support'))
            @include('admin.navbars.menus.support')
        @else
            <span></span>
        @endif

        @if (auth()->user()->hasRole('client'))
            @include('admin.navbars.menus.client')
        @else
            <span></span>
        @endif

        
        <!-- Heading -->
        @if (auth()->user()->hasRole('admin'))
            

            
            <div id="update_notification" style="display:none;" class="alert alert-info">
                <button type="button" style="margin-left: 20px" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="uptodate_notification" style="display:none;" class="alert alert-success">
                <button type="button" style="margin-left: 20px" class="close" data-dismiss="alert"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif


    </div>

    <!-- BOTÕES NO FINAL DO SIDEBAR -->
    <div class="d-flex flex-row align-items-center justify-content-start gap-2  mb-3 mobile-hidden"
        style="position: absolute; bottom: 0; left: 0; right: 0;" id="custom-sidebar-bottom">
        <!-- Botão de colapso -->
        <span class="bg-transparent border-0" id="collapse-sidebar"
            class="w-9 h-9 flex items-center justify-center cursor-pointer ">
            <i class="fa-solid fa-mattress-pillow" id="collapse-icon-custom" ></i>
        </span>

        <!-- Botão alternar tema -->
        <span id="theme-toggle-desktop" class="btn-chats ">
            <i id="theme-icon-desktop" class="fas fa-moon " style="cursor: pointer;" title="Alternar tema"></i>
        </span>
    </div>
</div>

</nav>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const html = document.documentElement;

  const themeToggleMobile = document.getElementById('theme-toggle-mobile');
  const themeIconMobile = document.getElementById('theme-icon');
  const themeToggleDesktop = document.getElementById('theme-toggle-desktop');
  const themeIconDesktop = document.getElementById('theme-icon-desktop');

  const updateIcon = (el, theme) => {
    if (!el) return;
    el.classList.remove('fa-moon', 'fa-sun');
    const prefixes = ['fa-solid','fa-regular','fas','far','fal','fab'];
    let prefix = prefixes.find(p => el.classList.contains(p)) || 'fa-solid';
    if (!el.classList.contains(prefix)) {
      el.classList.add(prefix);
    }
    el.classList.add(theme === 'dark' ? 'fa-sun' : 'fa-moon');
  };

  const setTheme = (theme) => {
    html.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
    updateIcon(themeIconDesktop, theme);
    updateIcon(themeIconMobile, theme);
  };

  const savedTheme = localStorage.getItem('theme') || html.getAttribute('data-theme') || 'light';
  setTheme(savedTheme);

  const toggleTheme = () => {
    const current = html.getAttribute('data-theme') || 'light';
    setTheme(current === 'dark' ? 'light' : 'dark');
  };

  [themeToggleDesktop, themeToggleMobile].forEach(btn => {
    if (!btn) return;
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      toggleTheme();
    });
  });

  [themeIconDesktop, themeIconMobile].forEach(icon => {
    if (!icon) return;
    icon.addEventListener('click', (e) => {
      e.stopPropagation();
      toggleTheme();
    });
  });

  const collapseBtn = document.getElementById('collapse-sidebar');
  const sidebar = document.getElementById('sidenav-main');
  collapseBtn?.addEventListener('click', () => {
    if (window.innerWidth >= 768 && sidebar) {
      sidebar.classList.toggle('collapsed');
      document.body.classList.toggle('sidebar-collapsed');
    }
  });
  
});
</script>
@endpush


