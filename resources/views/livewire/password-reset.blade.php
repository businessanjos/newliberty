<div>
    @section('admin_title')
        Alterar senha
    @endsection
    @if (session()->has('message'))
        <div class="alert alert-success" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show">
            {{ session('error') }}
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

        {{-- Password --}}
        <div class="row">
            <div class="col-md-4 mb-3">
                <x-label for="passwordOld" value="{{ __('DIGITE SUA SENHA') }}" />
                <x-input type="password" class="form-control"
                    wire:model.defer="passwordOld"  />
            </div>
            <div class="col-md-4 mb-3">
                <x-label for="password" value="{{ __('NOVA SENHA') }}" />
                <x-input type="password" class="form-control"
                    wire:model.defer="password"  />
            </div>

            <div class="col-md-4 mb-3">
                <x-label for="password_confirmation" value="{{ __('CONFIRME NOVA SENHA') }}" />
                <x-input id="password_confirmation" type="password" class="form-control"
                    wire:model.defer="password_confirmation" />
            </div>
        </div>
        <hr>

        {{-- Botão --}}
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Salvar
            </button>
        </div>
    </form>

</div>
