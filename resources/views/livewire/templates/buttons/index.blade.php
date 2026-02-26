<div class="row mt-0 col-12">
    <h4> Botões <span style="color :#9a9a9a"> (Opcional) </span> </h4>
    <p>Crie botões que permitam que os clientes respondam à sua mensagem ou cliquem em um link. É possível adicionar até 3 botões.</p>
    <select
        @if(sizeof($this->buttons) >= 3) disabled  @endif
        class="form-control w-50"
        wire:model.live="btn_type"
        @if(sizeof($this->buttons) >= 3) style="color:gray !important;"  @endif

        @change="$wire.addButton($wire.btn_type); $wire.btn_type = 0;">
        <option value="0" selected disabled> + Adicionar Botão</option>
        <option value="QUICK_REPLY">QUICK_REPLY</option>
        <option value="URL">URL</option>
    </select>

    @if (sizeof($buttons) != 0)
        <div class="col-12 rounded mt-3 pb-4" style="border: 1px solid #c89d52">
            @foreach ($buttons as $button)
                <livewire:templates.buttons.button wire:model="buttons.{{$loop->index}}" :index="$loop->index" :key="$loop->index"/>
            @endforeach
        </div>
    @endif
</div>
