<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    //
    public function index()
    {

        $data = [
            'value4' => 'Valor da variavel passada pelo controlador',
        ];

        return View('home', $data);
    }

    public function Showclients()
    {
        $clientes = [
            ['id' => 1, 'nome' => 'Cliente 1', 'email' => 'cliente1@example.com'],
            ['id' => 2, 'nome' => 'Cliente 2', 'email' => 'cliente2@example.com'],
            ['id' => 3, 'nome' => 'Cliente 3', 'email' => 'cliente3@example.com'],
            ['id' => 4, 'nome' => 'Cliente 4', 'email' => 'cliente4@example.com']
        ];

        return View('clients', compact('clientes'));
    }
}
