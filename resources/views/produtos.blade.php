@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
    <h2>Produtos</h2>

    @if($nome && $preco)
        <p>Nome: {{ $nome }}</p>
        <p>Preço: R$ {{ number_format($preco, 2, ',', '.') }}</p>
    @else
        <p>Nenhum produto foi informado.</p>
    @endif
@endsection
