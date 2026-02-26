@extends('layouts.app', ['title' => 'Modelos'])

@section('content')
    @include('companies.partials.header', ['title' => 'Modelos'])
    <div class="container-fluid mt--7">
        <div class="row">
            @if (session('success'))
                <div class="alert alert-success">
                    <strong> {{ session('success') }} </strong>
                </div>
            @endif
            <div class="col-xl-12 order-xl-1">
                <div class="card">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Modelos</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('admin.openai-model.index') }}"
                                    class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="heading-small text-muted mb-4">Informações do modelo</h6>
                        <div class="pl-lg-4">
                            <form method="post" action="{{ route('admin.openai-model.update', $model->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="name">Nome do modelo</label>
                                    <input type="text" name="name" id="name"
                                        class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                        placeholder="Modelo da OpenAI 4o mini"
                                        required autofocus value="{{$model->name}}">
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="form-group{{ $errors->has('api_name') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="api_name">Nome do modelo para a api</label>
                                    <input type="text" name="api_name" id="api_name"
                                        class="form-control form-control-alternative{{ $errors->has('api_name') ? ' is-invalid' : '' }}"
                                        placeholder="gpt-4.1"
                                        required autofocus value="{{$model->api_name}}">
                                    @if ($errors->has('api_name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('api_name') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success mt-4">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        {{ __('Save') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footers.auth')
@endsection
