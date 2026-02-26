<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0"> Etiquetas </h1>
    </div>
    <div class="card custom-card">

        <div class="card-body">
            <form class="form" action="{{ isset($tag) ? route('tags.update', $tag->id) : route('tags.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($tag)) @method('PUT') @endif

                <div class="tab-content" id="myTabContent">
                    <div class="row gy-4 align-items-end"
                        x-data="{ tipoMensagem: '{{ old('type', isset($tag) && $tag->keyword ? '0' : (isset($tag) && $tag->context ? '6' : '')) }}' }">

                        {{-- Nome --}}
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                            <label for="name" class="form-label">Nome</label>
                            <span class="required"></span>
                            <input type="text" class="form-control" id="name" name="name"
                                value="{{ $tag->name ?? old('name') }}" placeholder="Ex: Digite o nome da etiqueta">
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        </div>

                        {{-- Cor --}}
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <label for="color" class="form-label">Cor</label>
                            <span class="required"></span>
                            <select class="form-control" id="color" name="color" >
                                <option value="">Selecione uma cor</option>
                                <option value="primary" {{ old('color', isset($tag) ? $tag->color : '') == 'primary' ? 'selected' : '' }}>
                                    Azul
                                </option>
                                <option value="success" {{ old('color', isset($tag) ? $tag->color : '') == 'success' ? 'selected' : '' }}>
                                    Verde
                                </option>
                                <option value="danger" {{ old('color', isset($tag) ? $tag->color : '') == 'danger' ? 'selected' : '' }}>
                                    Vermelho
                                </option>
                                <option value="warning" {{ old('color', isset($tag) ? $tag->color : '') == 'warning' ? 'selected' : '' }}>
                                    Amarelo
                                </option>
                                <option value="info" {{ old('color', isset($tag) ? $tag->color : '') == 'info' ? 'selected' : '' }}>
                                    Ciano
                                </option>
                                <option value="dark" {{ old('color', isset($tag) ? $tag->color : '') == 'dark' ? 'selected' : '' }}>
                                    Preto
                                </option>
                                <option value="pink" {{ old('color', isset($tag) ? $tag->color : '') == 'pink' ? 'selected' : '' }}>
                                    Rosa
                                </option>
                            </select>
                            <span class="text-danger">{{ $errors->first('color') }}</span>
                        </div>

                        {{-- Tipo de Mensagem --}}
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <label for="tipo_mensagem" class="form-label">Tipo de Mensagem</label>
                            <span class="required"></span>
                            <select x-model="tipoMensagem" id="tipo_mensagem" name="type" class="form-control" >
                                <option value="">Selecione </option>
                                <option value="0" {{ old('type', isset($tag) ? $tag->type : '') == '0' ? 'selected' : '' }}>Origem do Lead</option>
                                <option value="6" {{ old('type', isset($tag) ? $tag->type : '') == '6' ? 'selected' : '' }}>Qualificação</option>
                            </select>
                            <span class="text-danger">{{ $errors->first('type') }}</span>
                        </div>

                        {{-- Palavra-chave (mostra apenas se tipo = mensagem_inicial) --}}
                        <div x-cloak x-show="tipoMensagem === '0'" class="mt-3 col-xl-12 col-lg-6 col-md-6 col-sm-12">
                            <label for="keyword" class="form-label">Palavra chave</label>
                            <span class="required"></span>
                            <input type="text" class="form-control" id="keyword" name="keyword"
                                value="{{ $tag->keyword ?? old('keyword') }}" placeholder="Ex: Olá vim pelo instragram">
                            <span class="text-danger">Informe a palavra chave da campanha</span>
                        </div>

                        {{-- Contexto e IA (mostra apenas se tipo = contexto_mensagem) --}}
                        <template x-if="tipoMensagem !== '0' && tipoMensagem !== '' ">
                            <div class="col-12 mt-3">
                                <div class="row gy-3 ">

                                    {{-- Textarea Contexto --}}
                                    <div class="col-md-8">
                                        <label for="context" class="form-label">Contexto</label>
                                        <span class="required"></span>
                                        <textarea name="context" class="form-control" placeholder="Ex: Atribuir a tag, quando o cliente falar sobre emagrecimento." id="context"
                                            rows="4">{{ $tag->context ?? old('context') }}</textarea>
                                        <span class="text-danger">{{ $errors->first('context') }}</span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="separator my-4"></div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('tags.index') }}" class="btn btn-light me-3">Voltar</a>
                        <button type="submit" data-kt-contacts-type="submit" class="btn btn-primary">
                            <span class="indicator-label">Salvar</span>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
