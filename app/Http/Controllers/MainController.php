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
}
