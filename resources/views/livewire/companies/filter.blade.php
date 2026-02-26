<div x-data="{ filter: 'today' }" class="d-flex flex-column gap-3 w-100">

    <!-- Linha de filtros -->
    <div class="d-flex flex-wrap gap-3 align-items-start justify-content-between">

        <!-- Select Período -->
        <div class="d-flex flex-column m-2">
            <label class="fw-bold mb-1">Período:</label>
            <select x-model="filter" wire:model="filterPeriod" wire:change="updateFilters"
                class="form-control form-control-alternative select2init">
                <option value="" disabled>Selecione</option>
                <option value="today">Hoje</option>
                <option value="week">Esta semana</option>
                <option value="month">Este mês</option>
                <option value="quarter">Este trimestre</option>
                <option value="year">Este ano</option>
                <option value="custom">Personalizado</option>
            </select>
        </div>

        <!-- Datas Personalizadas -->
        <template x-if="filter === 'custom'">
            <div class="d-flex flex-wrap">
                <div class="d-flex flex-column m-2">
                    <label class="fw-bold mb-1">Data Inicial:</label>
                    <input type="date" wire:model="customStartDate" wire:change="updateFilters"
                        class="w-auto h-100 form-control form-control-alternative form-control-sm">
                </div>
                <div class="d-flex flex-column m-2">
                    <label class="fw-bold mb-1">Data Final:</label>
                    <input type="date" wire:model="customEndDate" wire:change="updateFilters"
                        class="w-auto h-100 form-control form-control-alternative form-control-sm">
                </div>
            </div>
        </template>

        <!-- Etiquetas -->
        <div
            class="d-flex flex-column m-2"
            wire:ignore
            x-data="{
                tags: @entangle('tag_id').live
            }"
            x-init="
                $nextTick(() => {
                    let select = $('#tags_ids');

                    select.select2({
                        width: '100%',
                        placeholder: 'Selecione as etiquetas',
                        allowClear: true
                    });

                    // set inicial
                    select.val(tags).trigger('change.select2');

                    // Select2 -> Alpine -> Livewire
                    select.on('change', function () {
                        tags = $(this).val();
                        $wire.updateFilters();
                    });

                    // Livewire -> Select2
                    $watch('tags', value => {
                        select.val(value).trigger('change.select2');
                    });
                })
            "
        >
            <label class="fw-bold mb-1">Etiquetas:</label>

            <select
                id="tags_ids"
                multiple
                class="form-control js-example-basic-multiple"
            >
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Spinner -->
        <div wire:loading wire:target="filterPeriod,customStartDate,customEndDate,tag_id,updateFilters,getInfos"
            class="text-center m-2">
            <div class="d-flex flex-column m-2">
                <label class="fw-bold mb-1">Carregando</label>
                <div class="spinner-border text-primary" role="status">
                    <x-loading.spinner wire:loading.class='rotate-show'
                        wire:target='filterPeriod,customStartDate,customEndDate,tag_id,updateFilters,getInfos' />
                </div>
            </div>
        </div>
    </div>

</div>
