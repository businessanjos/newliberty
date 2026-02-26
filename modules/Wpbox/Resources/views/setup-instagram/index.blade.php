@extends('layouts.app', ['title' => __('Instagram Setup')])

@section('head')
  <link rel="stylesheet" href="{{ asset('livewire/spinner.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
@endsection

@section('content')
  <div class="container-fluid">
    @include('wpbox::setup-instagram._content', ['company' => $company ?? null])
  </div>
@endsection

@push('scripts')
  @include('wpbox::setup-instagram._scripts')
@endpush
