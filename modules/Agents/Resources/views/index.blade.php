@extends('general.index', $setup)
@section('tbody')
    @foreach ($setup['items'] as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->manager == 1 ? 'Sim' : 'Nao'  }}</td>
            <?php
                $param=[];
                $param[$setup['parameter_name']]=$item->id;
            ?>
            <td>
                <a href="{{ route( $setup['webroute_path']."edit",$param) }}" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-pencil"></i></a>
                <a href="{{ route( $setup['webroute_path']."delete",$param) }}" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i></a>
                <a href="{{ route( $setup['webroute_path']."loginas",["agent"=>$item->id]) }}" class="btn btn-outline-success btn-sm">{{ __('Login as') }}</a>
            </td>
        </tr> 
    @endforeach
@endsection