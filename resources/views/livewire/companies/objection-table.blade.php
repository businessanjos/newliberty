<div x-data="{
    deleteItem(id) {
    Swal.fire({
        title: 'Você tem certeza?',
        text: 'Você realmente deseja remover esse registro?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sim',
        cancelButtonText: 'Não'
    }).then((result) => {
        if (result.isConfirmed) {
            $wire.set('itemId', id);
            $wire.dispatch('delete');
        }
    });
}
}">
    <div>
        @section('admin_title')
            Objeções
        @endsection
    </div>
    <div class="row">
        <div class="col-md-8 d-flex justify-content-end mt-3 mb-3">
            <input class="form-control mx-3" wire:model.live="search" type="search"
                placeholder="Pesquisar pela objeção">
        </div>

        <div class="col-md-4 d-flex justify-content-end mt-3 mb-3">
            <a href="{{ route('objections.create') }}" class="btn btn-icon btn-primary btn-wave" data-bs-toggle="tooltip"
                data-bs-placement="top" title="Cadastrar Objeção">
                <i class='ni ni-fat-add'></i>
            </a>
        </div>

    </div>
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead >
                <tr>
                    <th scope="col">Objeção</th>
                    <th scope="col">Resposta</th>
                    <th class="text-center" scope="col">Açoes</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allobjections as $objection)
                <tr>
                    <td>{{ $objection->objection }}</td>
                    <td>{{ $objection->response }}</td>

                    <td class="text-center">
                        <div class="hstack gap-2 justify-content-center">
                            <a href="{{ route('objections.edit', $objection->id) }}"
                                class="btn btn-sm btn-outline-primary" title="Editar Objeção"
                                data-bs-toggle="tooltip">
                                <i class="fa-solid fa-pencil" title="Editar"></i>
                            </a>

                            <button data-id="{{ $objection->id }}" x-on:click="deleteItem('{{ $objection->id }}')"
                                class="btn btn-sm btn-danger text-white btn-delete-item-objection"
                                title="Excluir Objeção" data-bs-toggle="tooltip">
                                <i class="fa-solid fa-trash" title="Excluir"></i>
                            </button>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
        {{ $allobjections->links(data:['scrollTo' => false]) }}    
</div>



