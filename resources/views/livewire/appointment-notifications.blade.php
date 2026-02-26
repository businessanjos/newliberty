<div wire:poll.300000ms="loadNotifications">
    <li class="nav-item dropdown">
        <a href="javascript:void(0);"
           class="nav-link dropdown-toggle position-relative"
           data-bs-toggle="dropdown"
           data-bs-auto-close="outside"
           id="messageDropdown"
           aria-expanded="false">

            <i style="font-size: 33px; margin-top: 5px"
               class="ni ni-bell-55 color-ryko"></i>

            @if($unreadCount > 0)
                <span class="badge bg-danger rounded-pill header-icon-badge pulse text-white">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>

        <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg p-0"
             aria-labelledby="messageDropdown"
             data-bs-auto-close="false"
             wire:ignore.self>

            <div class="dropdown-header bg-ryko text-white">
                <h6 class="text-white mb-0">Notificações</h6>
            </div>

            <div class="list-group list-group-flush"
                 style="max-height: 300px; overflow-y: auto;">

                @forelse($notifications as $notification)
                    <button type="button"
                            wire:click="markAsRead({{ $notification->id }})"
                            class="list-group-item list-group-item-action text-start
                                   {{ $notification->read ? '' : 'bg-ryko-notification' }}">

                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 text-gray">
                                {{ $notification->message }}
                            </h6>
                            <small>
                                {{ $notification->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </button>
                @empty
                    <div class="list-group-item text-center">
                        <p class="mb-0">Nenhuma notificação</p>
                    </div>
                @endforelse
            </div>

            {{-- Botão Exibir Mais --}}
            @if($notifications->count() >= $limit)
                <div class="text-center py-2 border-top">
                    <button type="button"
                            wire:click="loadMore"
                            class="btn btn-sm btn-outline-secondary w-100"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Exibir mais</span>
                        <span wire:loading>Carregando...</span>
                    </button>
                </div>
            @endif

            {{-- Marcar todas como lidas --}}
            @if($notifications->where('read', false)->count() > 0)
                <div class="dropdown-footer text-center py-2 border-top">
                    <button type="button"
                            wire:click="markAllAsRead"
                            class="btn btn-link color-ryko">
                        Marcar todas como lidas
                    </button>
                </div>
            @endif

        </div>
    </li>
</div>
