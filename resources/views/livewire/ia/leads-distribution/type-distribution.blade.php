<div>
    <h6 class="fw-bold mb-2">Tipo de Distribuição: </h6>
    <div class="d-flex flex-column gap-2">
        <label class="border rounded p-3 form-check d-flex align-items-center selectable-card cursor-pointer">
            <input type="radio" style="border: 1px solid #ccc !important"
                class="ml-1 form-check-input custom-lead-distribution me-3" name="distribution_type" value="manual"
                wire:model.live="distribution_type">
            <div class="flex-grow-1 ml-5">
                <strong>Distribuição Manual</strong>
                <div class="text-muted small">Escolha o atendente e os leads específicos</div>
            </div>
        </label>

        <label class="border rounded p-3 form-check d-flex align-items-center selectable-card cursor-pointer">
            <input type="radio" style="border: 1px solid #ccc !important"
                class="ml-1 form-check-input custom-lead-distribution me-3" name="distribution_type" value="automatic"
                wire:model.live="distribution_type">
            <div class="flex-grow-1 ml-5">
                <strong>Distribuição Automática</strong>
                <div class="text-muted small">Distribui igualmente entre atendentes online</div>
            </div>
        </label>
    </div>
</div>
