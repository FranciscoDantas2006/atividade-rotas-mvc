@extends('layouts.app')

@section('title', 'Fornecedores')

@section('content')
    <h2>Fornecedor</h2>

    <p>Nome: {{ $nome }}</p>
    <p>Categoria: {{ $categoria }}</p>

    @if($status == 'ativo')
        <p>Status: Ativo ✅</p>
    @else
        <p>Status: Inativo ❌</p>
    @endif
@endsection
