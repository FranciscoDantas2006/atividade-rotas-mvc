<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = [
            ['nome' => 'João', 'email' => 'joao@email.com'],
            ['nome' => 'Maria', 'email' => 'maria@email.com'],
            ['nome' => 'Carlos', 'email' => 'carlos@email.com'],
            ['nome' => 'Ana', 'email' => 'ana@email.com']
        ];

        return view('clientes', compact('clientes'));
    }
}
