@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>

    <form>
        <label>Email:</label><br>
        <input type="email"><br><br>

        <label>Senha:</label><br>
        <input type="password"><br><br>

        <button type="submit">Entrar</button>
    </form>
@endsection
