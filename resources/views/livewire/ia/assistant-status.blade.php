<div class="d-flex justify-content-between align-items-center w-100">

    <div>
        <strong>Assistente de IA</strong><br>
        <span class="{{ $assistant_status ? 'text-success' : 'text-danger' }}">
            ● {{ $assistant_status ? 'Ligado' : 'Desligado' }}
        </span>
    </div>

    <label class="custom-toggle m-0">
        <input type="checkbox"
               id="assistantStatus"
               wire:model="assistant_status"
               wire:click="updateAssistantStatus($event.target.checked)"
               value="1"
               {{ $assistant_status ? 'checked' : '' }}>
        <span class="custom-toggle-slider {{ $assistant_status ? 'custom-toggle-slider-success-follow' : 'custom-toggle-slider-danger-follow' }} rounded-circle"></span>
    </label>

</div>