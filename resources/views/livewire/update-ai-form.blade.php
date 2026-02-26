<div>
    <x-form-section submit="saveAISettings">
        <x-slot name="title">
            {{ __('AI Config') }}
        </x-slot>
    
        <x-slot name="description">
            {{ __('AI Description') }}
        </x-slot>
    
        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="name_ai" value="{{ __('Nome da IA') }}" />
                <x-input id="name_ai" type="text" class="mt-1 block w-full" wire:model="state.name_ai"  />
                <x-input-error for="name_ai" class="mt-2" />
            </div>
    
            <div class="col-span-6 sm:col-span-4">
                <x-label for="link_schedule" value="{{ __('Link para agendamento') }}" />
                <x-input id="link_schedule" type="text" class="mt-1 block w-full" wire:model="state.link_schedule" />
                <x-input-error for="link_schedule" class="mt-2" />
            </div>
    
            <div class="col-span-6 sm:col-span-4">
                <x-label for="methods" value="{{ __('Métodos') }}" />
                <x-input id="methods" type="text" class="mt-1 block w-full" placeholder="Ex: Harmonização facial, botox, depilação a laser" wire:model="state.methods" />
                <x-input-error for="methods" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="price" value="{{ __('Valor da consulta') }}" />
                <x-input id="price" type="text" class="mt-1 block w-full" placeholder="Ex: R$ 100" wire:model="state.price" />
                <x-input-error for="price" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="treatment_price" value="{{ __('Valor do tratamento') }}" />
                <x-input id="treatment_price" type="text" placeholder="Ex: R$ 100 a R$ 200" class="mt-1 block w-full" wire:model="state.treatment_price" />
                <x-input-error for="treatment_price" class="mt-2" />
            </div>
            
            <div class="col-span-6 sm:col-span-4">
                <x-label for="doctor" value="{{ __('Doutor(a)') }}" />
                <x-input id="doctor" type="text" class="mt-1 block w-full" wire:model="state.doctor" />
                <x-input-error for="doctor" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="about_us" value="{{ __('Conte sobre sua empresa') }}" />
                <textarea class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full{{ $errors->has('about_us') ? ' is-invalid' : '' }}" name="about_us" id="about_us" rows="4" cols="50" wire:model="state.about_us">{{ old('about_us') }}</textarea>
                <x-input-error for="about_us" class="mt-2" />
            </div>
        </x-slot>
    
        <x-slot name="actions">
            <x-action-message class="mr-3" on="saved">
                {{ __('Saved.') }}
            </x-action-message>
    
            <x-button>
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-form-section>
</div>
