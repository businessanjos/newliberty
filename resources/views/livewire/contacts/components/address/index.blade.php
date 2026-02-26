<div>
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">CEP</label>
            <input 
            type="text" 
            wire:model="address.zip_code" 
            placeholder="00000-000"
            @if(!is_null($address))
            x-mask="99999-999" 
            @endif
            class="zip_code form-control"
            >
        </div>
        <div class="col-md-8">
            <label class="form-label">Rua / Logradouro</label>
            <input type="text" wire:model="address.street" class="form-control" placeholder="Ex: Rua Uirapuru" >
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <label class="form-label">Número</label>
            <input type="text" wire:model="address.number" class="form-control" placeholder="550">
        </div>
        <div class="col-md-9">
            <label class="form-label">Complemento</label>
            <input type="text" wire:model="address.complement" class="form-control" placeholder="Ex: Prédio em frente a um estacionamento">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Bairro</label>
            <input type="text" wire:model="address.district" class="form-control" placeholder="Ex: Centro">
        </div>
        <div class="col-md-6">
            <label class="form-label">Cidade</label>
            <input type="text" wire:model="address.city" class="form-control" placeholder="Ex: Arapongas">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select wire:model="address.state_id" class="form-select">
            <option value="">Selecione</option>
            @foreach ($states as $state)
                <option value="{{ $state->short_name }}">{{ $state->name }}</option>
            @endforeach
        </select>
    </div>
</div>
@script
<script>

$(document).on('blur', ".zip_code", function() {
        var cep = $(this).val().replace(/\D/g, '');
        //Consulta o webservice viacep.com.br/
        $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", function(dados) {
            if (!("erro" in dados)) {
                console.log(dados);
                @this.set('address.state_id', dados.uf);
                @this.set('address.street', dados.logradouro);
                @this.set('address.district', dados.bairro);
                @this.set('address.city', dados.localidade);
                @this.set('address.complement', dados.complemento);
            } else {
                @this.set('address.zip_code', '');
            }
        });
    });
</script>

@endscript
