@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <h2>Lista de Clientes</h2>

    @if(count($clientes) > 0)
        <ul>
            @foreach($clientes as $cliente)
                <li>
                    {{ $cliente['nome'] }} - {{ $cliente['email'] }}
                </li>
            @endforeach
        </ul>
    @else
        <p>Nenhum cliente cadastrado.</p>
    @endif
@endsection
