@extends('layouts.app', ['title' => __('Referral')])

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="header pb-7 pt-4 pt-md-7">
    </div>

    @if (!auth()->user()->company->external_wallet_id)
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center shadow-sm border rounded-4">
                <div class="card-body py-5">
                    <i class="fa-solid fa-triangle-exclamation fa-3x text-warning mb-3"></i>
                    <h4 class="mb-3">Seu perfil está incompleto</h4>
                    <p class="text-muted mb-4">Complete seu cadastro para acessar o painel de indicações e acompanhar seus ganhos.</p>
                    <a href="{{ route('profile.show') }}" class="btn btn-primary px-4 py-2">
                        <i class="fa-solid fa-user-edit mr-2"></i>Completar Perfil
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="container-fluid mt--7">
        <!-- Header -->
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <span class="font-weight-bold fs-4">Painel de Indicações</span>
                    <p class="text-muted">Olá, <strong>{{ Auth()->user()->name }}</strong>! Acompanhe suas indicações e ganhos.</p>
                </div>
                <div class="text-end">
                    <small class="text-muted">Seu código de indicação</small>
                    <div>
                        <span class="font-weight-bold text-primary fs-5">{{ Auth()->user()->company->referral }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Link de Indicação -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-share-alt"></i>
                <span class="font-weight-bold fs-4 ml-2">Seu Link de Indicação</span>
            </div>
            <div class="card-body">
                <div class="input-group">
                    <input type="text" class="form-control bg-transparent" readonly
                        value="{{ route('referral', auth()->user()->company->referral) }}">
                    <button class="btn btn-outline-primary" onclick="copyReferralLink()">
                        <i class="fas fa-copy mr-2"></i>Copiar
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <p class="mb-1 text-muted">Total de Indicações</p>
                            <h1 class="mb-0 fw-bold">{{ Auth()->user()->company->referrals()->count() }}</h1>
                        </div>
                        <i class="fa-solid fa-users fs-3 text-primary"></i>
                    </div>
                </div>
            </div>

            <!-- Indicações Ativas -->
            <div class="col-md-3">
                <div class="card shadow-sm border rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <p class="mb-1 text-muted">Indicações Ativas</p>
                            <h1 class="mb-0 fw-bold text-success">{{ Auth::user()->company->activeReferrals()->count() }}</h1>
                        </div>
                        <i class="fa-solid fa-user-check fs-3 text-success"></i>
                    </div>
                </div>
            </div>

            <!-- Total Ganho -->
            <div class="col-md-3">
                <div class="card shadow-sm border rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <p class="mb-1 text-muted">Total Ganho</p>
                            <h1 class="mb-0 fw-bold text-success">R$ {{ number_format($totalComissoes, 2, ',', '.') }}</h1>
                        </div>
                        <i class="fa-solid fa-sack-dollar fs-3 text-success"></i>
                    </div>
                </div>
            </div>
            <!-- Pendente -->
            <div class="col-md-3">
                <div class="card shadow-sm border rounded-4">
                    <div class="card-body d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <p class="mb-1 text-muted">Pendente</p>
                            <h1 class="mb-0 fw-bold text-warning">R$ {{ number_format($totalComissoesPendentes, 2, ',', '.') }}</h1>
                        </div>
                        <i class="fa-regular fa-clock fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs row mb-3 col-12 m-auto bg-transparent px-0 border-bottom-0" id="referralTabs"
            role="tablist">
            <li class="nav-item col-6 p-0" role="presentation">
                <button class="nav-link w-100 py-2 rounded-top-4 fw-semibold text-dark bg-white border border-bottom-0 shadow-sm active"
                    id="overview-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#overview"
                    type="button"
                    style="transition: background 0.2s, color 0.2s;">
                    <i class="fa-solid fa-chart-pie me-2"></i> Visão Geral
                </button>
            </li>
            <li class="nav-item col-6 p-0" role="presentation">
                <button class="nav-link w-100 py-2 rounded-top-4 fw-semibold text-dark bg-white border border-bottom-0 shadow-sm"
                    id="referrals-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#referrals"
                    type="button"
                    style="transition: background 0.2s, color 0.2s;">
                    <i class="fa-solid fa-list me-2"></i> Todas as Indicações
                </button>
            </li>
        </ul>

        <div class="tab-content" id="referralTabsContent">
            <div class="tab-pane fade show active rounded mb-5" id="overview">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <span class="fs-5 fw-bold d-block">Indicações Recentes</span>
                                <span class="d-block">Suas últimas indicações</span>
                            </div>
                            @forelse(Auth::user()->company->referrals()->orderBy('created_at', 'desc')->limit(5)->get() as $company)
                                <div class="d-flex justify-content-between align-items-center rounded-3 p-3">
                                    <div>
                                        <div class="fw-bold">{{ $company->user->name }}</div>
                                        <div class="text-muted small">{{ $company->user->email }}</div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge {{ $company->user->subscription->isExpired() ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} d-inline-flex align-items-center mb-1">
                                            <i class="bi bi-check-circle mr-1"></i> {{ $company->user->subscription->isExpired() ? 'Inativo' : 'Ativo' }}
                                        </span>
                                        <div class="text-muted small mt-1">{{ $company->created_at->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="d-flex justify-content-center align-items-center rounded-3 p-3">
                                    <div>
                                        <div class="fw-bold">Nenhuma indicação encontrada</div>
                                        <div class="text-muted small">Você ainda não fez nenhuma indicação</div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Todas as Indicações -->
            <div class="tab-pane fade" id="referrals">
                <div class="card">
                    <div class="card-header">Lista de Indicações</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Data de Entrada</th>
                                    <th>Comissão</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($comissoesPorCliente as $cliente)
                                    <tr>
                                        <td>
                                            <strong>{{ $cliente['cliente'] }}</strong><br>
                                            <small class="text-muted">{{ $cliente['email'] }}</small>
                                        </td>
                                        <td>{{ $cliente['data_entrada'] }}</td>
                                        <td>R$ {{ number_format($cliente['comissao'], 2, ',', '.') }}</td>
                                        <td>
                                            <span class="badge {{ $cliente['status'] == 'Ativo' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} d-inline-flex align-items-center mb-1">
                                                <i class="bi bi-check-circle mr-1"></i> {{ $cliente['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="text-center">
                                        <td colspan="4">Nenhuma indicação encontrada</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection
<script>
    function copyReferralLink() {
        const input = document.querySelector('input[readonly]');
        navigator.clipboard.writeText(input.value).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Link copiado!',
                text: 'O link de indicação foi copiado para a área de transferência.',
                showConfirmButton: false,
                timer: 1800,
                timerProgressBar: true,
                background: '#fff',
                color: '#222',
                customClass: {
                    popup: 'rounded-4 shadow'
                }
            });
        });
    }
</script>
