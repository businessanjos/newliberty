<div>
    @if (session()->has('message'))
        <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('message') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Erro!</strong> Corrija os campos abaixo:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form wire:submit.prevent="update({{ auth()->user()->id }})">
        @if (!auth()->user()->type_of_person)
            <div class="alert alert-danger">
                <span>Finalize a configuração da sua conta para poder continuar.</span>
            </div>
        @endif
        {{-- Tipo de Pessoa --}}
        <div>
            <div class="mt-3">
                <label>
                    <input type="radio" wire:model.live="type_of_person" value="0"> Física
                </label>
                <label>
                    <input type="radio" wire:model.live="type_of_person" value="1"> Jurídica
                </label>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <x-label for="document" value="{{ __('Documento') }}" />
                    <x-input x-mask="{{ $type_of_person == 0 ? '999.999.999-99' : '99.999.999/9999-99' }}" readonly id="document" type="text" class="form-control"
                        wire:model.defer="document" autocomplete="document" />
                </div>
                @if ($type_of_person == '0')
                    <div class="col-md-6 mb-3">
                        <x-label for="rg" value="{{ __('RG') }}" />
                        <x-input x-mask="99.999.999-9" id="rg" type="text" class="form-control"
                            wire:model.defer="rg" autocomplete="rg" />
                    </div>
                @elseif ($type_of_person == '1')
                        <div class="col-md-6 mb-3">
                            <x-label for="inscricao_estadual" value="{{ __('Inscrição Estadual') }}" />
                            <x-input id="ie" x-mask="99.999.999-99" type="text" class="form-control"
                                wire:model.defer="ie" autocomplete="inscricao_estadual" />
                        </div>
                @endif
            </div>
            <hr>
        </div>

        {{-- Dados Pessoais --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Nome</label>
                <input id="name" type="text"
                    class=" border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm form-control"
                    wire:model.defer="name" autocomplete ="name">
            </div>
            <div class="col-md-3 mb-3">
                <label for="email" class="form-label">Email</label>
                <x-input id="email" type="email" class="form-control" readonly wire:model.defer="email" autocomplete="email" />
            </div>

            <div class="col-md-3 mb-3">
                <label for="phone" class="form-label">Telefone</label>
                <x-input id="phone" x-mask="(99) 99999-9999" type="text" class="form-control" wire:model.defer="phone" autocomplete="phone" />
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">
                    Email para comissionamento(Asaas)
                </label>
                <x-input id="external_email" type="email" class="form-control" wire:model.defer="external_email" autocomplete="external_email" />
                    <small class="form-text text-muted">
                        Utilizaremos esse e-mail para enviar os pagamentos de comissão.
                    </small>
                     @error('external_email') <span class="error text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-3 mb-3">
                 <label for="external_document" class="form-label">
                    Documento(Asaas)
                </label>
                <x-input id="external_document" type="text" class="form-control" data-mask-for-cpf-cnpj
                wire:model.defer="external_document" autocomplete="external_document" />
                @error('external_document') <span class="error text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Endereço --}}
        <h5 class="mt-4">Endereço</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="zipcode" class="form-label">CEP</label>
                <x-input type="text" x-mask="99999-999" class="form-control city_zip_code"
                    wire:model.defer="zip_code" />
            </div>
            <div class="col-md-6 mb-3">
                <label for="logradouro" class="form-label">Logradouro</label>
                <x-input type="text" class="form-control address" readonly wire:model="address" />
            </div>
            <div class="col-md-3 mb-3">
                <label for="number" class="form-label">Número</label>
                <x-input id="number" type="text" class="form-control" wire:model="number" />
            </div>
            <div class="col-md-3 mb-3">
                <label for="bairro" class="form-label">Bairro</label>
                <x-input type="text" class="form-control district" readonly wire:model="district" />
            </div>
            <div class="col-md-3 mb-3">
                <label for="cidade" class="form-label">Cidade</label>
                <x-input type="text" class="form-control city" readonly wire:model="city" />
            </div>
            <div class="col-md-3 mb-3">
                <label for="uf" class="form-label">UF</label>
                <x-input type="text" class="form-control uf" readonly wire:model="state" />
            </div>
            <div class="col-md-6 mb-3">
                <label for="complemento" class="form-label">Complemento</label>
                <x-input id="complemento" type="text" class="form-control complement"
                    wire:model.defer="complement" />
            </div>
        </div>

        {{-- Botão --}}
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Salvar
            </button>
        </div>
    </form>
    @push('scripts')
        <script>
            $(document).on('blur', ".city_zip_code", function() {

                var cep = $(this).val().replace(/\D/g, '');
                //Consulta o webservice viacep.com.br/
                $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function(dados) {
                    if (!("erro" in dados)) {
                        //Atualiza os campos com os valores da consulta.
                        @this.set('address', dados.logradouro);
                        @this.set('district', dados.bairro);
                        @this.set('city', dados.localidade);
                        @this.set('state', dados.uf);
                        @this.set('complement', dados.complemento);
                    } else {
                        @this.set('zip_code', '');
                    }
                });
            });

            $(document).on('keydown', '[data-mask-for-cpf-cnpj]', function (e) {
                var digit = e.key.replace(/\D/g, '');

                var value = $(this).val().replace(/\D/g, '');

                var size = value.concat(digit).length;

                $(this).mask((size <= 11) ? '000.000.000-00' : '00.000.000/0000-00');
            });
        </script>
    @endpush
</div>
