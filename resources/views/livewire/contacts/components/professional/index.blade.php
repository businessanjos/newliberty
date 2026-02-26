<div>
    <div class="mb-3">
        <label class="form-label">Empresa</label>
        <input type="text" wire:model="professional.enterprise" class="form-control" placeholder="Digite o nome da empresa que trabalha">
    </div>
    <div class="mb-3">
        <label class="form-label">Cargo / Função</label>
        <input type="text" wire:model="professional.role" class="form-control" placeholder="Digite o cargo ou função que trabalha">
    </div>
    <div class="mb-3">
        <label class="form-label">Observações</label>
        <textarea wire:model="professional.observations" class="form-control" rows="4" placeholder="Adicione observações sobre o contato..."></textarea>
    </div>
</div>
