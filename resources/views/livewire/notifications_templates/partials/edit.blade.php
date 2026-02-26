@extends('layouts.app')
@section('content')
    <div>
    @section('admin_title')
        Editar Notificação por template
    @endsection
    <div class="header pb-1 pt-1 pt-md-8"">
    </div>
    <div class="container-fluid">
        @livewire('notifications_templates.edit', ['notificationTemplateId' => $notificationTemplateId])
    </div>
</div>
@endsection
