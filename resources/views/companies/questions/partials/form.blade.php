<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0"> Duvidas </h1>
    </div>
    <div class="card custom-card">

        <div class="card-body">
            <form class="form" action="{{ isset($question) ? route('questions.update', $question->id) : route('questions.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($question)) @method('PUT') @endif

                <div class="tab-content" id="myTabContent">
                    <div class="row gy-4 align-items-end">

                        {{-- Duvida --}}
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                            <label for="question" class="form-label">Duvida</label>
                            <span class="required"></span>
                            <input type="text" class="form-control" id="question" name="question"
                                value="{{ $question->question ?? old('question') }}" placeholder="Ex: Digite uma duvida recorrente">
                            <span class="text-danger">{{ $errors->first('question') }}</span>
                        </div>

                        {{-- Resposta --}}
                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                            <label for="response" class="form-label">Resposta</label>
                            <span class="required"></span>
                            <textarea class="form-control" id="response" name="response"
                                 placeholder="Ex: Digite resposta" rows="4" maxlength="191">{{ $question->response ?? old('response') }}</textarea>
                            <span class="text-danger">{{ $errors->first('response') }}</span>
                        </div>

                    </div>

                    <div class="separator my-4"></div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('ai-training.index') }}" class="btn btn-light me-3">Voltar</a>
                        <button type="submit" data-kt-contacts-type="submit" class="btn btn-primary">
                            <span class="indicator-label">Salvar</span>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
