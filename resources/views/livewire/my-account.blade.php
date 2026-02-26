<div>
    @section('admin_title')
        Minha Conta 💰
    @endsection

    @section('css')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @endsection

    @if (session()->has('message'))
        <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('message') }}
        </div>
    @endif

    @switch($step)
        @case(1)
            <div class="row my-4 d-flex justify-content-center">
                <div class="col-8">
                    @if (!$user->hasRole('admin') && $user->hasRole('owner'))
                        @php
                            $trialEndsAt = $user->created_at->addDays(env('TRIAL_PERIOD_DAYS', 30));
                            $subscription = $user->subscription;
                            $isTrialPeriod = $subscription && !$subscription->isExpired() ? false : now()->lessThanOrEqualTo($trialEndsAt);
                            $company = $user->company;
                        @endphp

                        @if ($isTrialPeriod && !$company->referral_id || $company->referral_id == 28)
                            {{-- Período de trial --}}
                            <div class="alert alert-info" role="alert">
                                Você está no período de teste. Faltam <strong>{{ now()->startOfDay()->diffInDays($trialEndsAt->endOfDay()) - 1 }}</strong> dias para que a cobrança seja efetuada automaticamente no seu cartão de crédito.
                            </div>
                        @else
                            @if ($subscription && !$subscription->isExpired() || $company->referral_id)
                                {{-- Assinatura ativa --}}
                                <div class="alert @if($user->subscription->ends_at && !is_null($user->subscription->external_subscription_id)) alert-success @else alert-warning @endif" role="alert">
                                    @if ($user->subscription->ends_at)
                                        @if(is_null($user->subscription->external_subscription_id))
                                            Sua conta não possui um Plano. Selecione um plano abaixo para continuar utilizando o serviço após:
                                            <strong>{{ $user->subscription->ends_at->format('d/m/Y') }}</strong>
                                        @else
                                            Sua assinatura está ativa.
                                            A sua próxima cobrança será em:
                                            <strong>{{ $user->subscription->ends_at->format('d/m/Y') }}</strong>
                                        @endif
                                    @else
                                        Consulte os detalhes da sua assinatura para a próxima data de vencimento.
                                    @endif
                                </div>
                            @else
                                {{-- Assinatura expirada --}}
                                <div class="alert alert-warning" role="alert">
                                    Sua conta não possui uma assinatura ativa. Selecione um plano abaixo para continuar utilizando o serviço.
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
                <div class="w-100"></div>
                @foreach ($plans as $plan)
                    <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-4 col-sm-12 mb-4">
                        <div
                            class="card custom-card h-100 overflow-hidden border {{ $user->subscription && $user->subscription->subscription_plan_id == $plan->id && $user->subscription->external_subscription_id ? 'border-success' : 'border-primary' }}">
                            <div class="card-body p-0">
                                <div
                                    class="px-1 py-2 {{ $user->subscription && $user->subscription->subscription_plan_id == $plan->id && $user->subscription->external_subscription_id ? 'bg-success' : 'bg-primary' }} op-5">
                                </div>
                                <div class="p-4 d-flex flex-column justify-content-between h-100">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="fs-15 fw-semibold">{{ $plan->name }}</div>
                                        </div>
                                        <div class="fs-25 fw-bold mb-1">
                                            {{ $plan->price }}
                                            <sub class="text-muted fw-semibold fs-11 ms-1">/ por
                                                {{ $plan->period == 1 ? 'mês' : 'ano' }} </sub>
                                        </div>
                                        <div class="mb-1 text-muted">{{ $plan->description }}</div>
                                        <hr>
                                        <ul class="list-unstyled mb-0">
                                            @foreach (explode(',', $plan->features) as $key => $feature)
                                                <li class="d-flex align-items-center mb-3">
                                                    <span class="me-2">
                                                        <i class="ri-checkbox-circle-line fs-15 text-success"></i>
                                                    </span>
                                                    <span>{{ $key + 1 }}. {{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @if ($user->subscription && $user->subscription->subscription_plan_id == $plan->id && $user->subscription->external_subscription_id)
                                        <button type="buton" class="btn btn-danger btn-wave waves-effect waves-light mb-3 mx-0 btn-cancel-subscription mt-auto" wire:loading.class='disabled'>
                                            Cancelar assinatura
                                        </button>
                                    @endif

                                    <button
                                        class="btn btn-wave waves-effect waves-light mb-3 {{ $user->subscription && $user->subscription->external_subscription_id && $user->subscription->subscription_plan_id == $plan->id ? 'btn-success' : 'btn-primary' }}"
                                        wire:click="setPlan({{ $plan->id }})" wire:loading.class='disabled'>
                                        {{ $user->subscription && $user->subscription->subscription_plan_id == $plan->id && $user->subscription->external_subscription_id ? 'Atualizar dados de pagamento' : 'Selecionar plano' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @break

        @case(2)
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row my-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="">
                                <h5 class="card-title mb-0">Finalize sua assinatura do {{ $currentPlan->name }}</h5>
                                <small class="text-muted">Preencha com seus detalhes para finalizar sua assinatura</small>
                            </div>
                            <div class="">
                                <a href="#" wire:click='$set("step", 1)'>
                                    <i class="bi bi-chevron-left"></i> voltar aos planos
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label for="company" class="form-label">Empresa</label>
                                    <input type="text" class="form-control" id="company" value="{{ $company->name }}"
                                        disabled />
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email"
                                        value="{{ $company->user->email }}" disabled />
                                </div>

                                @if (!$hasAddress)
                                    <hr>
                                    <div class="alert alert-danger" role="alert">
                                        <p class="mb-0">⚠️ Aviso rápido! Como essa é sua primeira assinatura, precisamos do seu endereço pra emitir a nota fiscal. Depois disso, é só alegria — você pode revisar ou atualizar essas informações no seu perfil sempre que quiser.</p>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-8 mb-3">
                                            <label for="document" class="form-label">Documento</label>
                                            <input type="text" class="form-control" id="document" wire:model="document" />
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="addressZipCode" class="form-label">CEP</label>
                                            <input type="text" class="form-control" id="addressZipCode" wire:model="addressZipCode" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-5 mb-3">
                                            <label for="addressStreet" class="form-label">Rua</label>
                                            <input type="text" class="form-control" id="addressStreet" wire:model="addressStreet" @readonly(true) />
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label for="addressNumber" class="form-label">Número</label>
                                            <input type="text" class="form-control" id="addressNumber" wire:model="addressNumber" />
                                        </div>
                                        <div class="col-md-5 mb-3">
                                            <label for="addressComplement" class="form-label">Complemento (Opcional)</label>
                                            <input type="text" class="form-control" id="addressComplement" wire:model="addressComplement" />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="addressNeighborhood" class="form-label">Bairro</label>
                                            <input type="text" class="form-control" id="addressNeighborhood" wire:model="addressNeighborhood" @readonly(true) />
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="addressCity" class="form-label">Cidade</label>
                                            <input type="text" class="form-control" id="addressCity" wire:model="addressCity" @readonly(true) />
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label for="addressState" class="form-label">Estado</label>
                                            <input type="text" class="form-control" id="addressState" wire:model="addressState" @readonly(true) />
                                        </div>
                                    </div>
                                @endif

                                <hr />

                                <div class="mb-3">
                                    <label class="form-label d-block">Método de Pagamento</label>
                                    @if($externalSubscription && isset($externalSubscription['creditCard']))
                                        <div class="form-check border rounded p-3 mb-2">
                                            <div class="ml-3">
                                                <input class="form-check-input" type="radio" name="paymentMethod"
                                                    id="current" value="current_card" wire:model.live="paymentMethod" />
                                                <label class="form-check-label" for="current">Cartão atual com final {{ $externalSubscription['creditCard']['creditCardNumber'] }}</label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="form-check border rounded p-3 mb-2">
                                        <div class="ml-3">
                                            <input class="form-check-input" type="radio" name="paymentMethod"
                                                id="cartao_credito" value="credit_card" wire:model.live="paymentMethod" @checked(!isset($externalSubscription)) />
                                            <label class="form-check-label" for="cartao_credito">Cartão de Crédito</label>
                                        </div>
                                    </div>
                                        <div class="form-check border rounded p-3 mb-2">
                                            <div class="ml-3">
                                                <input class="form-check-input" type="radio" name="paymentMethod" id="pix"
                                                    value="pix" wire:model.live="paymentMethod" />
                                                <label class="form-check-label" for="pix">Pix</label>
                                            </div>
                                        </div>
                                    @if ($currentPlan->period == 1)
                                        <div class="form-check border rounded p-3 mb-2">
                                            <div class="ml-3">
                                                <input class="form-check-input" type="radio" name="paymentMethod" id="boleto"
                                                    value="boleto" wire:model.live="paymentMethod" />
                                                <label class="form-check-label" for="boleto">Boleto</label>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if ($paymentMethod == 'credit_card')
                                    <div class="border rounded p-4 mb-4">
                                        <div class="mb-3">
                                            <label for="cardName" class="form-label text-white">Nome Completo</label>
                                            <input type="text" class="form-control" id="cardName" wire:model="cardName" required />
                                        </div>

                                        <div class="mb-3">
                                            <label for="cardNumber" class=" text-white">Número do Cartão</label>
                                            <div class="input-group mb-2 mr-sm-2">
                                                <div class="input-group-prepend">
                                                  <div class="input-group-text">
                                                        <img src="{{ Vite::asset("resources/img/cards/{$flag}.svg") }}" style="width: 35px">
                                                  </div>
                                                </div>
                                                <input type="text" class="form-control pl-3" id="cardNumber" wire:model="cardNumber" required />
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3" wire:ignore>
                                                <label for="cardExpiry" class="form-label">Data de Validade</label>
                                                <input type="text" class="form-control" id="cardExpiry" wire:model="cardExpiry" required />
                                            </div>
                                            <div class="col-md-6 mb-3" wire:ignore>
                                                <label for="cardCvc" class="form-label">CVV</label>
                                                <input type="text" class="form-control" id="cardCvc" wire:model="cardCvc" required />
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input border-primary" type="checkbox" value="1" wire:model.live='useTwoCards' id="twoCardsOption">
                                                    <label class="form-check-label" for="twoCardsOption">
                                                        Deseja utilizar dois cartões?
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        @if($useTwoCards)
                                            <div class="mb-3">
                                                <label for="secondCardName" class="form-label">Nome Completo</label>
                                                <input type="text" class="form-control" id="secondCardName" wire:model="secondCardName" required />
                                            </div>

                                            <div class="mb-3">
                                                <label for="secondCardNumber" class="form-label">Número do Cartão</label>
                                                <div class="input-group mb-2 mr-sm-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">
                                                                <img src="{{ Vite::asset("resources/img/cards/{$flag}.svg") }}" style="width: 35px">
                                                        </div>
                                                    </div>
                                                    <input type="text" class="form-control pl-3" id="secondCardNumber" wire:model="secondCardNumber" required />
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3" wire:ignore>
                                                    <label for="secondCardExpiry" class="form-label">Data de Validade</label>
                                                    <input type="text" class="form-control" id="secondCardExpiry" wire:model="secondCardExpiry" required />
                                                </div>
                                                <div class="col-md-6 mb-3" wire:ignore>
                                                    <label for="secondCardCvc" class="form-label">CVV</label>
                                                    <input type="text" class="form-control" id="secondCardCvc" wire:model="secondCardCvc" required />
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <button type="button" class="btn btn-primary w-100" wire:click="checkout"
                                    wire:loading.attr="disabled">
                                    Finalizar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Resumo</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-medium">{{ $currentPlan->name }}</span>
                                <span>{{ format_price($currentPlan->price, true) }}</span>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span>Cobrança</span>
                                <span>{{ $currentPlan->period == 1 ? 'Mensal' : 'Anual' }}</span>
                                <div>

                                </div>
                            </div>
                            <hr />
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Total</span>
                                <span>{{ format_price($currentPlan->price, true) }}</span>
                            </div>
                            <div class="text-muted small">
                                Você será cobrado em {{ format_price($currentPlan->price, true) }}
                                {{ $currentPlan->period == 1 ? 'mensalmente' : 'anualmente' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @break

        @case(3)
            <div class="container" style="max-width: 28rem; padding-top: 4rem; padding-bottom: 4rem; text-align: center;">
                <div class="mb-4 d-flex justify-content-center">
                    <i class="bi bi-check2-circle text-success" style="font-size: 5rem;"></i>
                </div>

                <h1 class="fw-bold mb-3">Assinatura bem-sucedida!</h1>

                <div class="bg-light p-4 rounded mb-5 text-start">
                    <h3 class="fw-bold mb-2 text-left">Detalhes da assinatura:</h3>
                    <ul class="list-unstyled small text-left">
                        <li><span class="text-muted">Plano:</span> {{ $currentPlan->name }}</li>
                        <li><span class="text-muted">Cobrança:</span> {{ $currentPlan->period == 1 ? 'Mensal' : 'Anual' }}
                        </li>
                        <li><span class="text-muted">Preço:</span>
                            {{ format_price($currentPlan->price, true) }}/{{ $currentPlan->period == 1 ? 'mensalmente' : 'anualmente' }}
                        </li>
                    </ul>

                    @if ($paymentMethod == 'pix')
                        <div>
                            <p>Finalize sua assinatura no Pix:</p>
                            <img src="data:image/png;base64,{{ $pixQrCode['encodedImage'] }}" width="200" height="200">
                            <div class="input-group my-3">
                                <input type="text" class="form-control" id="pixQrCode"
                                    value="{{ $pixQrCode['payload'] }}" readonly>
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button"
                                        onclick="navigator.clipboard.writeText('{{ $pixQrCode['payload'] }}')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($paymentMethod == 'boleto')
                        <div>
                            <p>Finalize sua assinatura no Boleto:</p>
                            <a class="btn btn-danger" href="#" wire:click='downloadBoleto("{{ $boleto['bankSlip']['bankSlipUrl'] }}")'>
                                <i class="bi bi-download"></i> Visualizar boleto
                            </a>
                            <div class="input-group my-3">
                                <input type="text" class="form-control" id="boleto"
                                    value="{{ $boleto['bankSlip']['identificationField'] }}" readonly>
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button"
                                        onclick="navigator.clipboard.writeText('{{ $boleto['bankSlip']['identificationField'] }}')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            <p>Utilize o código acima para pagar seu boleto no internet banking ou aplicativo do seu banco.</p>
                        </div>
                    @endif
                </div>

                <p class="text-muted mb-5">
                    Obrigado por se inscrever em nosso serviço. Agora você tem acesso a todas as funcionalidades incluídas no
                    seu plano.
                </p>

                <div class="d-grid gap-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary w-100">Voltar ao início</a>
                    <p class="small text-muted">Você pode gerenciar sua assinatura a qualquer momento no seu painel.</p>
                </div>
            </div>
        @break

    @endswitch

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function aplicarMascarasCartao() {
            $('#cardNumber').inputmask('9999 9999 9999 9999');
            $('#cardExpiry').inputmask('99/9999');
            $('#cardCvc').inputmask('999[9]');
            $('#secondCardNumber').inputmask('9999 9999 9999 9999');
            $('#secondCardExpiry').inputmask('99/9999');
            $('#secondCardCvc').inputmask('999[9]');
            $('#addressZipCode').inputmask('99999-999');
            $('#document').inputmask({
                mask: ['999.999.999-99', '99.999.999/9999-99'],
                removeMaskOnSubmit: true,
            });
        }

        document.addEventListener("livewire:initialized", () => {
            $(document).on('click', '.btn-cancel-subscription', function (e) {

                e.preventDefault();

                Swal.fire({
                    title: 'Você deseja cancelar a sua assinatura?',
                    html: `
                        <p class="text-justify">
                            Sua assinatura atual continuará ativa até o final do período contratado.
                            Após isso, ela será cancelada automaticamente e nenhuma nova cobrança será feita.
                        </p>

                        <div class="mt-3 text-start">
                            <label class="form-label fw-bold">Qual o motivo do cancelamento?</label>
                            <select id="cancel-reason" class="form-select">
                                <option value="0">Selecione uma opção</option>
                                <option value="1">O valor não faz sentido para mim agora</option>
                                <option value="2">Não gerou resultados suficientes</option>
                                <option value="3">Dificuldade na configuração ou uso</option>
                                <option value="4">Vou utilizar outra ferramenta</option>
                                <option value="5">Estou encerrando ou pausando minha operação</option>
                                <option value="6">Outro</option>
                            </select>

                            <textarea id="cancel-reason-other"
                                class="form-control mt-2 d-none"
                                placeholder="Descreva o motivo"></textarea>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sim, cancelar',
                    cancelButtonText: 'Não quero cancelar',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-info'
                    },
                    buttonsStyling: false,

                    didOpen: () => {
                        const select = document.getElementById('cancel-reason');
                        const textarea = document.getElementById('cancel-reason-other');

                        select.addEventListener('change', function () {
                            if (this.value === '6') {
                                textarea.classList.remove('d-none');
                            } else {
                                textarea.classList.add('d-none');
                                textarea.value = '';
                            }
                        });
                    },

                    preConfirm: () => {
                        const reason = document.getElementById('cancel-reason').value;
                        const other = document.getElementById('cancel-reason-other').value;

                        if (reason === '0') {
                            Swal.showValidationMessage('Selecione um motivo.');
                            return false;
                        }

                        if (reason === '6' && !other.trim()) {
                            Swal.showValidationMessage('Descreva o motivo.');
                            return false;
                        }

                        return {
                            reason: reason,
                            other: other
                        };
                    }

                }).then((result) => {

                    if (result.isConfirmed) {
                        @this.dispatch('cancelSubscription', { data: result.value });
                    }

                });
            });

            // 1st card
            $(document).on('change', '#cardNumber', function () {
                @this.set('cardNumber', $(this).val());
                @this.dispatch('setCardBrand', {number: $(this).val()});
            });
            $(document).on('change','#cardExpiry', function () {
                @this.set('cardExpiry', $(this).val());
            });
            $(document).on('change','#cardCvc', function () {
                @this.set('cardCvc', $(this).val());
            });

            // 2nd card
            $(document).on('change', '#secondCardNumber', function () {
                @this.set('secondCardNumber', $(this).val());
                @this.dispatch('setCardBrand', {number: $(this).val()});
            });
            $(document).on('change','#secondCardExpiry', function () {
                @this.set('secondCardExpiry', $(this).val());
            });
            $(document).on('change','#secondCardCvc', function () {
                @this.set('secondCardCvc', $(this).val());
            });

            $(document).on('change','#document', function () {
                @this.set('document', $(this).val());
            });
            $(document).on('change','#addressZipCode', function () {
                @this.set('addressZipCode', $(this).val().replace(/-/g, ''));
                @this.dispatch('getAddress');
            });

            Livewire.hook('morph.updating', (message, component) => {
                aplicarMascarasCartao();
            });
        });
    </script>
</div>
