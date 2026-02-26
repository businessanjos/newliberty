<div class="row">
    <div class="col-xl-12 mt-3">
        <form method="post" autocomplete="off" enctype="multipart/form-data"
            action="{{ isset($template) ? route('templates.update', $template->id) : route('templates.store') }}">
            @csrf
            @if (isset($template))
                @method('PUT')
            @endif
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Criar template</h3>
                        </div>
                        <div class="col-4 text-right">
                            {{-- <a href="http://localhost:8000/agent/list" class="btn btn-sm btn-primary">Voltar</a> --}}
                        </div>
                    </div>
                </div>

                <div class="col-12">
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-semibold form-label mt-3">
                                    <span class="required">Nome do template</span>
                                </label>
                                <input type="text" class="form-control form-control-solid" name="name" required
                                    maxlength="200"/>
                            </div>
                        </div>
                        <div class="col-3">
                            <label class="fs-6 fw-semibold form-label mt-3">
                                <span class="required">Categoria</span>
                            </label>
                            <select class="form-control form-control-alternative" aria-label="Default select example"
                                name="category" required>
                                <option selected>Selecione uma categoria</option>
                                <option value="utility">Utilidade</option>
                                <option value="authentication">Autenticação</option>
                                <option value="marketing">Marketing</option>
                            </select>
                        </div>
                        <div class="col-3">
                            <label class="fs-6 fw-semibold form-label mt-3">
                                <span class="required">Idioma do template</span>
                            </label>
                            <select class="form-control form-control-alternative" aria-label="Default select example"
                                name="language" required>
                                <option selected>Selecione a linguagem do Modelo</option>
                                <option value="pt_BR">Português</option>
                                <option value="en">Inglês</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="fv-row mb-7">
                                <label class="fs-6 fw-semibold form-label mt-3">
                                    <span class="required">Corpo</span>
                                </label>
                                <textarea class="form-control form-control-alternative" name="body" id="" cols="30" rows="8" required maxlength="550"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>
<div class="text-center">
    <button type="submit" class="btn btn-success mt-4">{{ __('Save') }}</button>
</div>
</form>
