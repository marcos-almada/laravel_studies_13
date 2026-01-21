<?php

namespace App\Livewire;

use Livewire\Component;

class ClienteComponent extends Component
{
    public $cliente;

    public function mount($cliente)
    {
        $this->cliente = $cliente;
    }

    public function render()
    {
        return view('livewire.cliente-component');
    }
}
