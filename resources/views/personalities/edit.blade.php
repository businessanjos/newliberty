@extends('layouts.app', ['title' => 'Personalidades'])

@section('content')
    @include('companies.partials.header', ['title' => 'Personalidades'])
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
                                <h3 class="mb-0">Personalidades</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('admin.personalities.index') }}"
                                    class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="heading-small text-muted mb-4">Informações da personalidade</h6>
                        <div class="pl-lg-4">
                            <form method="post" action="{{ route('admin.personalities.update', $personality->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="name">Personalidade</label>
                                    <input type="text" name="name" id="name"
                                        class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                        placeholder="Nome para personalidade"
                                        required autofocus value="{{$personality->name}}">
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group{{ $errors->has('prompt') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="prompt">Prompt</label>
                                    <textarea type="text" name="prompt" id="prompt"
                                        class="form-control form-control-alternative{{ $errors->has('prompt') ? ' is-invalid' : '' }}"
                                        placeholder="Descrição para personalidade"
                                        required autofocus > {{ $personality->prompt }} </textarea>
                                    @if ($errors->has('prompt'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('prompt') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success mt-4">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        {{ __('Save') }}</button>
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
