<div x-data="{ modalCampaign: $wire.entangle('modalCampaign').live }">
    <div class="table-responsive ">
        <div class="table-responsive">
            <table class="table align-items-center table-flush" style="text-align: center">
                <thead>
                    <tr>
                        <th scope="col"> Id </th>
                        <th scope="col"> Nome </th>
                        <th scope="col"> Template </th>
                        <th scope="col"> Status </th>
                        <th scope="col"> Começo </th>
                        <th scope="col"> Fim </th>
                        <th scope="col"> Progresso </th>
                        <th scope="col"> Ações </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaigns as $campaign)
                        <tr>
                            <td>
                                {{ $campaign->id }}
                            </td>
                            <td>
                                {{ $campaign->description }}
                            </td>
                            <td title="{{ $campaign->template->description ?? 'Sem nome' }}"
                                style="max-width: 20ch; overflow: hidden; text-overflow: ellipsis;">
                                {{ $campaign->template->description ?? 'Sem nome' }}
                            </td>
                            <td>
                                {{ \App\Enums\CampaignStatusEnum::from($campaign->status)->label() }}
                            </td>
                            <td>
                                {{ date_format(date_create($campaign->start), "d/m/Y H:i") }}
                            </td>
                            <td>
                                @if($campaign->end != '0000-00-00 00:00:00')
                                    {{ date_format(date_create($campaign->end), "d/m/Y H:i") }}
                                @endif

                                @if($campaign->end == '0000-00-00 00:00:00')
                                    Em andamento!
                                @endif
                            </td>
                            <td>
                                {{$this->countMessages($campaign)}}  ({{$this->percentMessages($campaign)}}%)
                            </td>
                            <td>
                                @if ($campaign->status == \App\Enums\CampaignStatusEnum::PROCESSING->value)
                                    <button class="btn btn-sm btn-outline-light"
                                        wire:click="changeStatus({{ $campaign->id }},{{ \App\Enums\CampaignStatusEnum::PAUSED }})">
                                        <i class="fa-solid fa-pause" title="Pausar"></i>
                                    </button>
                                @endif

                                @if ($campaign->status == \App\Enums\CampaignStatusEnum::PAUSED->value)
                                    <button class="btn btn-sm btn-outline-light"
                                        wire:click="changeStatus({{ $campaign->id }},{{ \App\Enums\CampaignStatusEnum::PROCESSING }})">
                                        <i class="fa-solid fa-play" title="Ativar"></i>
                                    </button>
                                @endif

                                @if (
                                    $campaign->status == \App\Enums\CampaignStatusEnum::PAUSED->value ||
                                        $campaign->status == \App\Enums\CampaignStatusEnum::PROCESSING->value)
                                    <button type="button" class="btn btn-sm btn-outline-warning"
                                        x-on:click="changeStatus({{ $campaign->id }},{{ \App\Enums\CampaignStatusEnum::STOPPED }}, '{{ \App\Enums\CampaignStatusEnum::STOPPED->label() }}')">
                                        <i class="fa-solid fa-stop"></i>
                                    </button>
                                @endif

                                @if ($campaign->status == \App\Enums\CampaignStatusEnum::SCHEDULED->value)
                                    <button type="button" class="btn btn-sm btn-outline-warning"
                                        x-on:click="changeStatus({{ $campaign->id }},{{ \App\Enums\CampaignStatusEnum::CANCELED }},  '{{ \App\Enums\CampaignStatusEnum::CANCELED->label() }}')">
                                        <i class="fa-solid fa-ban"></i>
                                    </button>
                                @endif

                                <button type="button" class="btn btn-sm btn-outline-light" data-toggle="modal"
                                    data-target="#modalMsg" wire:click="setModalCampaign({{$campaign->id}})">
                                    <i class="fa-solid fa-eye" title="Visualizar"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Você ainda não possui nenhuma campanha!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (!is_null($campaigns))
            <div class="row justify-content-end m-0">
                {{$campaigns->links()}}
            </div>
        @endif
    </div>

    <div wire:ignore.self class="modal fade" id="modalMsg" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">
                        @if (isset($modalCampaign) && !is_null($modalCampaign))
                            Progresso da campanha - {{$this->countMessages($modalCampaign)}}  ({{$this->percentMessages($modalCampaign)}}%)
                        @endif
                    </h3>
                    <button type="button btn-primary" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if (isset($modalCampaign) && !is_null($modalCampaign))
                        <div class="d-flex align-items-center flex-column">
                            @switch($modalCampaign->status)
                                @case($modalCampaign->status == \App\Enums\CampaignStatusEnum::PROCESSING->value)
                                    <h2> A campanha {{ $modalCampaign->description ?? 'Erro' }} em progresso! </h2>
                                @break

                                @case($modalCampaign->status == \App\Enums\CampaignStatusEnum::PAUSED->value)
                                    <h2> A campanha {{ $modalCampaign->description ?? 'Erro' }} está pausada! </h2>
                                @break

                                @case($modalCampaign->status == \App\Enums\CampaignStatusEnum::SCHEDULED->value)
                                    <h2> A campanha {{ $modalCampaign->description ?? 'Erro' }} está agendada para
                                        começar em {{ date_format(date_create($modalCampaign->start), "d/m/Y H:i") ?? 'Erro' }} ! </h2>
                                @break

                                @case($modalCampaign->status == \App\Enums\CampaignStatusEnum::FINISHED->value)
                                    <h2> A campanha {{ $modalCampaign->description ?? 'Erro' }} foi finalizada em
                                    {{ date_format(date_create($modalCampaign->end), "d/m/Y H:i") }}! </h2>
                                @break

                                @case($modalCampaign->status == \App\Enums\CampaignStatusEnum::CANCELED->value)
                                    <h2> A campanha {{ $modalCampaign->description ?? 'Erro' }} foi cancelada em
                                    {{ date_format(date_create($modalCampaign->end), "d/m/Y H:i") }}! </h2>
                                @break

                                @case($modalCampaign->status == \App\Enums\CampaignStatusEnum::STOPPED->value)
                                    <h2> A campanha {{ $modalCampaign->description ?? 'Erro' }} foi parada em
                                    {{ date_format(date_create($modalCampaign->end), "d/m/Y H:i") }}! </h2>
                                @break

                                @default
                            @endswitch
                            @if (
                                $modalCampaign->status != \App\Enums\CampaignStatusEnum::SCHEDULED->value &&
                                    $modalCampaign->status != \App\Enums\CampaignStatusEnum::CANCELED->value)
                                <h3> {{ $this->processedMessages() }}% das mensagens foram processadas! </h3>
                            @endif
                        </div>

                        @if (
                            $modalCampaign->status != \App\Enums\CampaignStatusEnum::SCHEDULED->value &&
                                $modalCampaign->status != \App\Enums\CampaignStatusEnum::CANCELED->value)
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    aria-valuenow="{{ $this->processedMessages() }}" aria-valuemin="0"
                                    aria-valuemax="100" style="width: {{ $this->processedMessages() }}%"></div>
                            </div>
                        @endif

                        <div class="table-responsive mt-2">
                            <table class="table align-items-center table-flush" style="text-align: center">
                                <thead>
                                    <tr>
                                        <th scope="col"> Nome </th>
                                        <th scope="col"> Número </th>
                                        <th scope="col"> Status </th>
                                        <th scope="col"> Última atualização </th>
                                        <th scope="col"> Ações </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($modalCampaign->contacts as $contact)
                                        <tr>
                                            <td>
                                                {{ $contact->name }}
                                            </td>
                                            <td>
                                                {{ $contact->phone }}
                                            </td>
                                            <td>
                                                {{ \App\Enums\CampaignStatusEnum::from($contact['contact_campaign_status']->status)->label() }}
                                            </td>
                                            <td>
                                                {{ date_format(date_create($contact['contact_campaign_status']->updated_at), "d/m/Y H:i") }}
                                            </td>
                                            <td>
                                                @if (
                                                    $contact['contact_campaign_status']->status == \App\Enums\CampaignStatusEnum::PAUSED->value ||
                                                        $contact['contact_campaign_status']->status == \App\Enums\CampaignStatusEnum::PROCESSING->value ||
                                                        $contact['contact_campaign_status']->status == \App\Enums\CampaignStatusEnum::SCHEDULED->value)
                                                    <button data-dismiss="modal" aria-label="Close" type="button" class="btn btn-sm btn-outline-warning"
                                                        x-on:click="removeContact({{ $modalCampaign->id }}, {{ $contact->id }}, '{{ $contact->name }}', '{{ $modalCampaign->description }}')">
                                                        <i class="fa-solid fa-remove"></i>
                                                    </button>
                                                @endif

                                                {{-- @if ($contact['contact_campaign_status']->status == \App\Enums\CampaignStatusEnum::FAILED->value)
                                                    <button data-dismiss="modal" aria-label="Close" type="button" class="btn btn-sm btn-outline-light">
                                                        <i class="fa-solid fa-refresh"></i>
                                                    </button>
                                                @endif --}}

                                                <button type="button" class="btn btn-sm btn-outline-light">
                                                    <a href="{{ route('contacts.edit', $contact->id) }}">
                                                        <i class="fa-solid fa-eye" title="Visualizar"></i>
                                                    </a>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">
                                                Não foi possível encontrar os contatos
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        function changeStatus(campaignId, statusId, statusLabel) {
            Swal.fire({
                title: 'Você tem certeza?',
                text: "Você realmente deseja mudar o status da campanha para \" " + statusLabel + " \" ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim',
                cancelButtonText: 'Não'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.changeStatus(campaignId, statusId);
                }
            });
        }

        function removeContact(campaignId, contactId, name, campaignName) {
            $('#modalMsg').modal('hide');

            Swal.fire({
                title: 'Você tem certeza?',
                text: "Você realmente deseja remover o contato \" " + name + " \" da campanha " + campaignName +
                    " ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim',
                cancelButtonText: 'Não'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.removeContactCampaign(campaignId, contactId)
                }
                $('#modalMsg').modal('show');
            });
        }
    </script>
</div>
