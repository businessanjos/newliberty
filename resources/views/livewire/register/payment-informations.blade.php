<div>
    <div class="p-4 mb-6 text-sm text-yellow-800 bg-yellow-100 rounded-lg border border-yellow-300 mt-3" role="alert">
        @if ($referral )
            <strong>Você está ativando sua Liberty com condição exclusiva de parceiro.
            Hoje será cobrada apenas a primeira mensalidade com 50% de desconto (R$ 498,5), que já inclui toda a ativação, personalização e acompanhamento inicial.
            Após isso, sua Liberty permanece ativa normalmente no plano escolhido, e você pode ajustar ou cancelar a qualquer momento, sem burocracia.
            Nosso time acompanhará você de perto para garantir que tudo esteja rodando perfeitamente desde o início.</strong>
        @endif
        @if (!$referral)
           💳 <strong>Fique tranquilo!</strong> Seu cartão será usado apenas quando o período de teste terminar.
            <br>
            <span class="inline-block mt-2">
                Não haverá nenhuma cobrança agora — você só será cobrado automaticamente após os <strong> {{ $company->niche->name == 'Automotivo' ? '7' : '30' }} dias</strong> do teste gratuito, caso não cancele antes. 😉
            </span> 
        @endif
    </div>

    <form method="POST" action="{{ route('store.payment-informations') }}" id="paymentForm">
        @csrf
        <div class="p-6 space-y-4">
            <div class="space-y-2">
                <label for="cardNumber" class="block text-sm font-medium text-white">Número do cartão</label>
                <div>
                    <div class="flex rounded-lg">
                        <span
                            class="p-2 inline-flex items-center min-w-fit rounded-l-md border border-e-0 border-gray-200 bg-gray-50 text-sm text-gray-500 dark:bg-neutral-700 dark:border-neutral-700 dark:text-neutral-400">
                            <img src="{{ Vite::asset("resources/img/cards/{$flag}.svg") }}" style="width: 40px">
                        </span>
                        <input type="text" id="cardNumber" name="cardNumber" value="{{ old('cardNumber') }}"
                            class="w-full border border-gray-300 rounded-r-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-6 gap-6 mt-8">
                <div class="space-y-2 sm:col-span-3">
                    <label for="cardExpiry" class="block text-sm font-medium text-white">Data de validade</label>
                    <input type="text" id="cardExpiry" name="cardExpiry" value="{{ old('cardExpiry') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>

                <div class="space-y-2 sm:col-span-3">
                    <label for="cardCvc" class="block text-sm font-medium text-white">CVC</label>
                    <input type="text" id="cardCvc" name="cardCvc" value="{{ old('cardCvc') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
            </div>

            <div class="space-y-2">
                <label for="cardName" class="block text-sm font-medium text-white">Nome completo do portador</label>
                <input type="text" id="cardName" name="cardName" value="{{ old('cardName') }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-6 gap-6 mt-8">
                <div class="space-y-2 sm:col-span-6">
                    <label for="document" class="block text-sm text-white"> Documento do portador</label>
                    <input type="text" id="document" name="document" value="{{ old('document') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-6 gap-6 mt-8">
                <div class="space-y-2 sm:col-span-3">
                    <label for="postalCode" class="block text-sm font-medium text-white">CEP</label>
                    <input type="text" id="postalCode" name="postalCode" value="{{ old('postalCode') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="space-y-2 sm:col-span-3">
                    <label for="addressNumber" class="block text-sm font-medium text-white ">Número do
                        endereço</label>
                    <input type="text" id="addressNumber" name="addressNumber" value="{{ old('addressNumber') }}"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-4">
                <button type="button" wire:click='logout' class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ml-4">
                    Sair
                </button>
                <button wire:submit class="btn-submit inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ml-4">
                    <div class="loader mr-3" style="display: none; width: 15px;"></div>
                    Salvar
                </button>
            </div>
        </div>
    </form>

    <script>
        function aplicarMascarasCartao() {
            $('#cardNumber').inputmask('9999 9999 9999 9999');
            $('#document').inputmask({
                mask: ['999.999.999-99', '99.999.999/9999-99'],
                removeMaskOnSubmit: true,
            });
        }

        document.addEventListener("livewire:initialized", () => {
            $('#paymentForm').on('submit', function() {
                $('.loader').show().parent().attr('disabled', true).removeClass('bg-gray-800').addClass('bg-gray-500');
            });

            aplicarMascarasCartao();
            $(document).on('change', '#cardNumber', function() {
                Livewire.dispatch('cardNumberChange', {
                    card: $(this).val()
                });
            });

            Livewire.hook('morph.updating', (message, component) => {
                aplicarMascarasCartao();
            });
        });
    </script>
</div>
