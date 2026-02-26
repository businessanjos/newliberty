<div>
    <div class="row mb-3">
        <div class="col-md-5">
            <label class="form-label required">Nome Completo </label>
            <input type="text" wire:model="basicData.name" class="form-control" placeholder="Ex: João Silva">
            @error('basicData.name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">CPF/CNPJ</label>
            <input type="text" id="cpf_cnpj" wire:model="basicData.cpf_cnpj" class="cpf_cnpj form-control"
                placeholder="000.000.000-00 ">
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label required" for="country_id">Pais</label>
                <select wire:model="basicData.country_id" class="form-control">
                    <option value="">Selecione</option>
                    @foreach ($countries as $country)
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                    @endforeach
                </select>
                @error('basicData.country_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>
    </div>

    <livewire:contacts.components.phones.index wire:model.live='basicData.phones' :erros="json_encode($errors->get('basicData.phones.*'))" />
    <livewire:contacts.components.emails.index wire:model.live='basicData.emails' />

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Data de Nascimento</label>
            <input type="date" wire:model="basicData.dob" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Gênero</label>
            <select wire:model="basicData.gender" class="form-control">
                <option value="">Selecione</option>
                <option value="0">Masculino</option>
                <option value="1">Feminino</option>
                <option value="2">Outro</option>
            </select>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">Origem do Lead</label>
            <select wire:model="basicData.lead_source" class="form-control">
                <option value="">Selecione</option>
                @foreach ($origemTags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label required">Canal de Conexão</label>
            <select wire:model="basicData.is_oficial" class="form-control">
                <option value="">Selecione</option>
                <option value="0">WhatsApp Web</option>
                <option value="1">WhatsApp Oficial</option>
            </select>
            @error('basicData.is_oficial') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Etapa do Funil</label>
        <select wire:model="basicData.funnel_stage" class="form-control">
            <option value="">Selecione</option>
            @foreach ($steps as $step)
            <option value="{{ $step->id }}">{{ $step->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Valor Potencial</label>
        <input type="number" wire:model="basicData.potential_value" class="form-control" step="0.01"
            placeholder="R$ 0,00">
    </div>
</div>
@push('scripts')
<script>
function formatarCpfCnpj(valor) {
        // 1. Remove tudo que não é dígito
        valor = valor.replace(/\D/g, '');

        if (valor.length <= 11) {
            // Máscara de CPF: 999.999.999-99
            valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
            valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
            valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        } else {
            // Máscara de CNPJ: 99.999.999/9999-99
            valor = valor.replace(/^(\d{2})(\d)/, '$1.$2');
            valor = valor.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
            valor = valor.replace(/\.(\d{3})(\d)/, '.$1/$2');
            valor = valor.replace(/(\d{4})(\d)/, '$1-$2');
            valor = valor.substring(0, 18); // Limita ao tamanho máximo do CNPJ formatado
        }

        return valor;
    }

    $('.cpf_cnpj').on('input', function(e) {
        $(this).val(formatarCpfCnpj($(this).val()));
    });
</script>
@endpush