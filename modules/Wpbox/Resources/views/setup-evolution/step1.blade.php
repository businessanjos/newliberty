<div class="card shadow max-height-vh-70 overflow-auto overflow-x-hidden">
    <div class="card-header shadow-lg">
        <b>{{ __('Step 1: Create developer account and a new Facebook app') }}</b>
    </div>
    <div class="card-body overflow-auto overflow-x-hidden scrollable-div" ref="scrollableDiv">
            <livewire:evolution.connect-wpp :$token $company/>
    </div>
</div>
