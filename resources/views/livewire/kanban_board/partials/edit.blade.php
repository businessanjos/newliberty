@extends('layouts.app')
@section('content')
    <div>
    @section('admin_title')
        Editar Kanban
    @endsection
    <div class="header pb-1 pt-1 pt-md-8"">
    </div>
    <div class="container-fluid">
        @livewire('kanban_board.edit', ['kanbanBoardId' => $kanbanBoardId])
    </div>
</div>
@endsection
