<div class="d-flex justify-content-between align-items-center w-100">

    <div>
        <strong>Atendente IA</strong><br>
        <span class="{{ $assistant_status_campaign ? 'text-success' : 'text-danger' }}">
            ● {{ $assistant_status_campaign ? 'Ligado' : 'Desligado' }}
        </span>
    </div>

    <label class="custom-toggle m-0">
        <input type="checkbox"
               id="assistantStatus"
               wire:model="assistant_status_campaign"
               wire:click="updateAssistantStatusCampaign($event.target.checked)"
               value="1"
               {{ $assistant_status_campaign ? 'checked' : '' }}>
        <span class="custom-toggle-slider {{ $assistant_status_campaign ? 'custom-toggle-slider-success-follow' : 'custom-toggle-slider-danger-follow' }} rounded-circle"></span>
    </label>

</div>
