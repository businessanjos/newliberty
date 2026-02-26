<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        {{ __('Profile Information') }}
    </x-slot>

    <x-slot name="description">
        {{ __("Update your account's profile information and email address.") }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4" x-data="{ type: @js(old('type_of_person', $state['type_of_person'] ?? '')) }">

            <div class="mb-2">
                <label>Tipo de pessoa:</label>
            </div>
            <label for="type" class="inline-flex items-center">
                <input type="radio" x-model="type" wire:model.defer="state.type_of_person" value="0"
                    class="mr-2">
                Física
            </label>
            <label for="type" class="inline-flex items-center ml-4">
                <input type="radio" x-model="type" wire:model.defer="state.type_of_person" value="1"
                    class="mr-2">
                Jurídica
            </label>

            <div class="mt-2">
                <x-label for="document" value="{{ __('document') }}" />
                <x-input id="document" type="text" class="mt-1 block w-full" wire:model.defer="state.document"
                    autocomplete="document" />
            </div>

            <div class="mt-2" x-show="type == '0'">
                <x-label for="rg" value="{{ __('RG') }}" class="mt-2" />
                <x-input id="rg" type="text" class="mt-1 block w-full" wire:model.defer="state.rg"
                    autocomplete="rg" />
            </div>
            <div class="mt-2" x-show="type == '1'">
                <x-label for="inscricao_estadual" value="{{ __('Inscrição Estadual') }}" class="mt-2" />
                <x-input id="ie" type="text" class="mt-1 block w-full" wire:model.defer="state.ie"
                    autocomplete="inscricao_estadual" />
            </div>
            <hr>

        </div>
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{ photoName: null, photoPreview: null }" class="col-span-6 sm:col-span-4">
                <!-- Profile Photo File Input -->
                <input type="file" class="hidden" wire:model="photo" x-ref="photo"
                    x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

                <x-label for="photo" value="{{ __('Photo') }}" />

                <!-- Current Profile Photo -->
                <div class="mt-2" x-show="! photoPreview">
                    <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}"
                        class="rounded-full h-20 w-20 object-cover">
                </div>

                <!-- New Profile Photo Preview -->
                <div class="mt-2" x-show="photoPreview" style="display: none;">
                    <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center"
                        x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                    </span>
                </div>

                <x-secondary-button class="mt-2 mr-2" type="button" x-on:click.prevent="$refs.photo.click()">
                    {{ __('Select A New Photo') }}
                </x-secondary-button>

                @if ($this->user->profile_photo_path)
                    <x-secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                        {{ __('Remove Photo') }}
                    </x-secondary-button>
                @endif

                <x-input-error for="photo" class="mt-2" />
            </div>
        @endif

        <!-- Name -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="name" value="{{ __('Name') }}" />
            <x-input id="name" type="text" class="mt-1 block w-full" wire:model.defer="state.name"
                autocomplete="name" />
            <x-input-error for="name" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="col-span-6 sm:col-span-4">
            <x-label for="email" value="{{ __('Email') }}" />
            <x-input id="email" type="email" class="mt-1 block w-full" wire:model.defer="state.email"
                autocomplete="username" />
            <x-input-error for="email" class="mt-2" />

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) &&
                    !$this->user->hasVerifiedEmail())
                <p class="text-sm mt-2">
                    {{ __('Your email address is unverified.') }}

                    <button type="button"
                        class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        wire:click.prevent="sendEmailVerification">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if ($this->verificationLinkSent)
                    <p v-show="verificationLinkSent" class="mt-2 font-medium text-sm text-green-600">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            @endif

        </div>

        <hr class="col-span-6 sm:col-span-4">

        <div class="col-span-6 sm:col-span-4">
            <x-label for="name" value="Informações de edereço" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="cep" value="{{ __('CEP') }}" />
            <x-input id="zipcode" type="text" class="city_zip_code mt-1 block w-full"
                wire:model.defer="state.zip_code" autocomplete="zip_code" />
            <x-input-error for="cep" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="logradouro" value="{{ __('Logradouro') }}" />
            <x-input id="logradouro" type="text" class="mt-1 block w-full" wire:model.defer="state.address"
                autocomplete="address" />
            <x-input-error for="logradouro" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="number" value="{{ __('Numero') }}" />
            <x-input id="number" type="text" class="mt-1 block w-full" wire:model.defer="state.number"
                autocomplete="number" />
            <x-input-error for="number" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="bairro" value="{{ __('Bairro') }}" />
            <x-input id="bairro" type="text" class="mt-1 block w-full" wire:model.defer="state.bairro"
                autocomplete="bairro" />
            <x-input-error for="bairro" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="cidade" value="{{ __('Cidade') }}" />
            <x-input id="cidade" type="text" class="mt-1 block w-full" wire:model.defer="state.cidade"
                autocomplete="cidade" />
            <x-input-error for="cidade" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="uf" value="{{ __('UF') }}" />
            <x-input id="uf" type="text" class="mt-1 block w-full" wire:model.defer="state.uf"
                autocomplete="uf" />
            <x-input-error for="uf" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="complemento" value="{{ __('Complemento') }}" />
            <x-input id="complemento" type="text" class="mt-1 block w-full" wire:model.defer="state.complemento"
                autocomplete="complemento" />
            <x-input-error for="complemento" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="telefone" value="{{ __('Telefone') }}" />
            <x-input id="telefone" type="text" class="mt-1 block w-full" wire:model.defer="state.telefone"
                autocomplete="telefone" />
            <x-input-error for="telefone" class="mt-2" />
        </div>



    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Saved.') }}
        </x-action-message>

        <x-button wire:loading.attr="disabled" wire:target="photo">
            {{ __('Save') }}
        </x-button>
    </x-slot>

</x-form-section>
@push('scripts')
    <script>
        $(document).on('blur', ".city_zip_code", function() {
            var cep = $(this).val().replace(/\D/g, '');
            console.log(cep);

            //Consulta o webservice viacep.com.br/
            $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function(dados) {
                if (!("erro" in dados)) {
                    console.log(dados);

                    //Atualiza os campos com os valores da consulta.
                    $(".address").val(dados.logradouro);
                    $(".district").val(dados.bairro);
                    $(".city").val(dados.localidade);
                    $(".uf").val(dados.uf);
                    $(".ibge").val(dados.ibge);
                    $(".country").val('Brasil');
                    $(".complement").val('');
                    $(".number").val('');
                    $('.address').find('.text-danger').remove();

                }
            });
        });
    </script>
@endpush
