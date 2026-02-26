@extends('layouts.app', ['title' => 'Cadastrar follow up'])

@section('content')
    <div class="header  pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0"> Editar uma regra de follow up </h3>
                            </div>
{{--                             <div class="col-4 text-right">
                                <a href="{{ route('follow-up-rule.index') }}"
                                    class="btn btn-sm btn-primary">Voltar</a>
                            </div> --}}
                        </div>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                <strong> {{ session('success') }} </strong>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                <strong> {{ session('error') }} </strong>
                            </div>
                        @endif

                        <div class="pl-lg-4">
                            <form method="post" action="{{ route('follow-up-rule.update', $followUp->id) }}" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <label class="form-control-label" for="hours">Inicio follow up após a última mensagem</label>
                                <div class="form-group d-flex">
                                    <input type="number" class="form-control" name="hours" min="0" step="1" style="max-width:70px;" value="{{$followUp->hours}}" />
                                    <span style="font-weight:500; font-size:30px;">:</span>
                                    <input type="number" class="form-control" name="minutes" min="0" max="59" step="1" style="max-width:70px;" value="{{$followUp->minutes}}" />
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    Atualizar
                                </button>
                            </form>
                            @error('hours')
                            <h1>
                                {{$message}}
                            </h1>
                            @enderror
                            @error('minutes')
                                {{$message}}
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
