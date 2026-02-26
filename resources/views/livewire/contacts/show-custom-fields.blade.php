<div>
    <div class="mb-2">
        <h3>Campos personalizados</h3>
    </div>
    <div class="mb-3" style="border-bottom: 1px solid #303336;">
        @foreach ($this->responseFields as $responseField)
            <div class="col-12 mb-3 p-0">
                <div class="d-flex flex-row justify-content-between align-items-center mb-2">
                    <label for="customField-{{ $responseField->customField->id }}"
                        class="fw-bold">{{ $responseField->customField->label }}:
                    </label>
                    <div>
                        <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" class="btn btn-success btn-sm"
                            title="Salvar alterações realizadas"
                            @click="updateCustomField({{ $responseField->id }})">
                            <i class="bi bi-save"></i> Salvar alterações
                        </button>
                        <button type="button" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Deletar campo personalizado"
                            @click="deleteCustomFieldToContact({{ $responseField->custom_field_id }}, {{ $responseField->contact_id }})">
                            <i class="bi bi-trash text-danger"></i>
                        </button>
                    </div>
                </div>

                @switch($responseField->customField->type)
                    @case('text')
                        <input type="text" class="form-control" value={{ $responseField->value }} id="custom-field-{{ $responseField->id }}">
                    @break

                    @case('textarea')
                        <textarea class="form-control" id="custom-field-{{ $responseField->id }}">{{ trim($responseField->value) }}</textarea>
                    @break

                    @case('number')
                        <input type="number" class="form-control" value={{ $responseField->value }} id="custom-field-{{ $responseField->id }}">
                    @break

                    @case('date')
                        <input type="date" class="form-control" value={{ $responseField->value }} id="custom-field-{{ $responseField->id }}">
                    @break

                    @case('select')
                        <select class="form-control" id="custom-field-{{ $responseField->id }}">
                            <option value="">Selecione...</option>
                            @foreach ($responseField->customField->options ?? [] as $option)
                                <option value="{{ $option }}" @if ($option == $responseField->value) selected @endif>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                    @break
                @endswitch
            </div>
        @endforeach
    </div>

    <div>
        @if (!empty($this->newFieldsValues))
            <div class="p-3 mb-3">
                <h5>Novos campos a adicionar:</h5>
                @foreach ($this->newFieldsValues as $fieldId => $value)
                    @php $fieldInfo = \App\Models\CustomField::find($fieldId); @endphp
                    <div class="mb-3">
                        <label class="fw-bold">{{ $fieldInfo->label }}</label>
                        @switch($fieldInfo->type)
                            @case('text')
                                <input type="text" class="form-control" wire:model="newFieldsValues.{{ $fieldId }}">
                            @break

                            @case('textarea')
                                <textarea class="form-control" wire:model="newFieldsValues.{{ $fieldId }}"></textarea>
                            @break

                            @case('number')
                                <input type="number" class="form-control" wire:model="newFieldsValues.{{ $fieldId }}">
                            @break

                            @case('date')
                                <input type="date" class="form-control" wire:model="newFieldsValues.{{ $fieldId }}">
                            @break

                            @case('select')
                                <select class="form-control" wire:model="newFieldsValues.{{ $fieldId }}"">
                                    <option disabled selected>Selecione...</option>
                                    @foreach ($fieldInfo->options ?? [] as $option)
                                        <option value="{{ $option }}">
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            @break
                        @endswitch
                    </div>
                @endforeach

                <button type="button" class="btn btn-success btn-sm" wire:click="saveNewFields">
                    <i class="bi bi-check-lg"></i> Salvar novos campos
                </button>
                <button type="button" class="btn btn-link btn-sm text-danger"
                    wire:click="$set('newFieldsValues', [])">Cancelar</button>
            </div>
        @endif

        @if ($this->notResponseFields->count() > 0)
            <div class="col-12 mb-3 p-0">
                <select class="form-control" wire:change="addNewField($event.target.value)">
                    <option value="" selected>+ Adicionar novo campo</option>
                    @foreach ($this->notResponseFields as $notField)
                        <option value="{{ $notField->id }}">
                            {{ $notField->label }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>
</div>
@script
    <script>
        window.deleteCustomFieldToContact = function(customFieldId, contactId) {
            Swal.fire({
                title: 'Você tem certeza?',
                text: "Deseja deletar este campo?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $wire.deleteCustomFieldToContact(customFieldId, contactId);
                }
            });
        }

        window.updateCustomField = function(responseFieldId) {
            Swal.fire({
                title: 'Você tem certeza?',
                text: "Deseja atualizar este campo?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const value = document.getElementById(`custom-field-${responseFieldId}`).value
                    $wire.updateCustomField(responseFieldId, value);
                }
            });
        }

        $wire.on('swal', (event) => {
            console.log(event)
            Swal.fire({
                title: event.title,
                text: event.text,
                icon: event.icon,
                confirmButtonColor: '#2DCE89',
            });
        });
    </script>
@endscript
