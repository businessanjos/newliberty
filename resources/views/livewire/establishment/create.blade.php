<div class="pl-lg-4">
    @csrf
    <div class="row">
        <div class="col-md-4 col-lg-4 col-sm-12 form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
            <label class="form-control-label required" for="name">Nome da estabelecimento</label>
            <input type="text" name="name" id="name" wire:model='name'
                class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                placeholder="Cliníca Saúde ..." required autofocus>
            @error('name')
                <span style="color: red">
                    <strong>{{ $errors->first('name') }}</strong>
                </span>
            @enderror
        </div>

        <div class="row col-sm-12 col-md-8 col-lg-8" x-data="{ country: @entangle('country_id') }">
            <!-- Select de País -->
            <div class="col-sm-12 col-md-4 col-lg-4 form-group{{ $errors->has('country_id') ? ' has-danger' : '' }}">
                <label class="form-control-label required" for="countries">País</label>
                <select class="form-control" id="countries" wire:model='country_id'>
                    <option value="">Selecione</option>
                    @foreach ($countries as $key => $country)
                        <option value="{{ $key }}">{{ $country }}</option>
                    @endforeach
                </select>
                @error('country_id')
                    <span style="color: red">
                        <strong>{{ $errors->first('country_id') }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Se país for Brasil (id 29), mostra os selects -->
            <div class="row col-sm-12 col-md-8 col-lg-8" x-show="country == 29">
                <div class="col-sm-12 col-md-6 col-lg-6 form-group{{ $errors->has('state') ? ' has-danger' : '' }}">
                    <label class="form-control-label required" for="states">UF</label>
                    <select class="form-control" id="states" wire:model='state' onchange="buscaCidadesEdit(this.value)">
                        <option value="">Selecione</option>
                        @foreach ($states as $key => $state)
                            <option value="{{ $state }}">{{ $state }}</option>
                        @endforeach
                    </select>
                    @error('state')
                        <span style="color: red">
                            <strong>{{ $errors->first('state') }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-sm-12 col-md-6 col-lg-6 form-group{{ $errors->has('city') ? ' has-danger' : '' }}">
                    <label class="form-control-label required" for="cities">Cidade</label>
                    <select class="cidade form-control" id="cities" wire:model='city'>
                        <option value="">Selecione</option>
                        {{-- As cidades são carregadas dinamicamente via JS --}}
                    </select>
                    @error('city')
                        <span style="color: red">
                            <strong>{{ $errors->first('city') }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <!-- Se país for diferente de Brasil, mostra inputs -->
            <div class="row col-sm-12 col-md-6 col-lg-6" x-show="country != 29">
                <div class="col-sm-12 col-md-6 col-lg-6 form-group{{ $errors->has('state') ? ' has-danger' : '' }}">
                    <label class="form-control-label required">Estado/Província</label>
                    <input type="text" class="form-control" wire:model="state" placeholder="Informe o estado">
                    @error('state')
                        <span style="color: red">
                            <strong>{{ $errors->first('state') }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="col-sm-12 col-md-6 col-lg-6 form-group{{ $errors->has('city') ? ' has-danger' : '' }}">
                    <label class="form-control-label required">Cidade</label>
                    <input type="text" class="form-control" wire:model="city" placeholder="Informe a cidade">
                    @error('city')
                        <span style="color: red">
                            <strong>{{ $errors->first('city') }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-sm-12 col-md-3 col-lg-3 form-group{{ $errors->has('neighborhood') ? ' has-danger' : '' }}">
            <label class="form-control-label required" for="neighborhood">Bairro</label>
            <input type="text" name="neighborhood" id="neighborhood" wire:model='neighborhood'
                class="form-control form-control-alternative{{ $errors->has('neighborhood') ? ' is-invalid' : '' }}"
                placeholder="Jardim araucária ..." required autofocus>
            @error('neighborhood')
                <span style="color: red">
                    <strong>{{ $errors->first('neighborhood') }}</strong>
                </span>
            @enderror
        </div>
        <div class="col-sm-12 col-md-4 col-lg-4 form-group{{ $errors->has('street') ? ' has-danger' : '' }}">
            <label class="form-control-label required" for="street">Rua</label>
            <input type="text" name="street" id="street" wire:model='street'
                class="form-control form-control-alternative{{ $errors->has('street') ? ' is-invalid' : '' }}"
                placeholder="Beija flor" required autofocus>
            @error('street')
                <span style="color: red">
                    <strong>{{ $errors->first('street') }}</strong>
                </span>
            @enderror
        </div>
        <div class="col-sm-12 col-md-2 col-lg-2 form-group{{ $errors->has('number') ? ' has-danger' : '' }}">
            <label class="form-control-label required" for="number">Número</label>
            <input type="text" name="number" id="number" wire:model='number'
                class="form-control form-control-alternative{{ $errors->has('number') ? ' is-invalid' : '' }}"
                placeholder="1103" required autofocus>
            @error('number')
                <span style="color: red">
                    <strong>{{ $errors->first('number') }}</strong>
                </span>
            @enderror
        </div>
        <div class="col-sm-12 col-md-3 col-lg-3 form-group{{ $errors->has('complement') ? ' has-danger' : '' }}">
            <label class="form-control-label" for="complement">Complemento</label>
            <input type="text" name="complement" id="complement" wire:model='complement'
                class="form-control form-control-alternative{{ $errors->has('complement') ? ' is-invalid' : '' }}"
                placeholder="Prédio em frente a um estacionamento" required autofocus>
            @if ($errors->has('complement'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('complement') }}</strong>
                </span>
            @endif
        </div>
        <input type="hidden" wire:model='company_id'>
        <div class="col-sm-12 col-md-4 col-lg-4 form-group{{ $errors->has('form.pix_key') ? ' has-danger' : '' }}">
            <label class="form-control-label" for="link_payment">Chave pix ou link para pagamento</label>
            <input type="text" name="pix_key" id="pix_key" wire:model='pix_key'
                class="form-control form-control-alternative{{ $errors->has('pix_key') ? ' is-invalid' : '' }}"
                placeholder="12.809.286/0001-30..." required autofocus>
            @error('pix_key')
                <span style="color: red">
                    <strong>{{ $errors->first('pix_key') }}</strong>
                </span>
            @enderror
        </div>
    </div>
    @include('livewire.establishment.partials.json_cidades')

    <h6 class="heading-small text-muted mb-4 required">Tipos de atendimento</h6>
        
    <div class="row">
        <div class="col-sm-12 col-md-2 col-lg-2 form-group">
            <label class="form-control-label" for="presence">Presencial</label>
            <input type="checkbox" class="form-control" name="presence" id="presence" wire:model='presence' required autofocus>
            
        </div>

        <div class="col-sm-12 col-md-2 col-lg-2 form-group">
            <label class="form-control-label" for="remote">Remoto</label>
            <input type="checkbox" class="form-control" name="remote" id="remote" wire:model='remote' required autofocus>
            @error('remote')
                <span style="color: red">
                    <strong>{{ $errors->first('remote') }}</strong>
                </span>
            @enderror
        </div>
        @error('presence')
            <span style="color: red">
                <strong>{{ $errors->first('presence') }}</strong>
            </span>
        @enderror
    </div>    

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success mt-4" wire:click='save'> 
            <i class="bi bi-save me-1"></i>{{ __('Save') }}
        </button>
    </div>

</div>
