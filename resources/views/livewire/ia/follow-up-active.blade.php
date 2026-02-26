<div class="d-flex justify-content-between align-items-center w-100">

    <div>
        <strong>Follow Up</strong><br>
        <span class="{{ $followup_active ? 'text-success' : 'text-danger' }}">
            ● {{ $followup_active ? 'Ligado' : 'Desligado' }}
        </span>
    </div>

    <label class="custom-toggle m-0">
        <input type="checkbox"
               id="followup_active"
               wire:model="followup_active"
               wire:click="updateFollowUpActive($event.target.checked)"
               value="1"
               {{ $followup_active ? 'checked' : '' }}>
        <span class="custom-toggle-slider {{ $followup_active ? 'custom-toggle-slider-success-follow' : 'custom-toggle-slider-danger-follow' }} rounded-circle"></span>
    </label>

</div>
