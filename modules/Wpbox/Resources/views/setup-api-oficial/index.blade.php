@extends('layouts.app', ['title' => __('Facebook Setup')])

@section('head')
  <link rel="stylesheet" href="{{ asset('livewire/spinner.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
@endsection

@section('content')
  <div class="container-fluid">
    @include('wpbox::setup-api-oficial._content', ['company' => $company ?? null])
  </div>
@endsection

@push('scripts')
  @include('wpbox::setup-api-oficial._scripts')
@endpush
