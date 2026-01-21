<?php

namespace App\Livewire;

use Livewire\Component;

class PropertiesComponent extends Component
{

    public string $value1 = 'Propriedade com valor definido';
    public string $value3;
    public string $value4;

    public function mount($value3, $value4) // usado para inicialização de propriedades por parametros
    {
        // Initialization logic here
        $this->value3 = $value3;
        $this->value4 = $value4;
    }

    public function render()
    {
        $value2 = 'Propriedade com valor definido dentro do método render'; // valor local

        return view('livewire.properties-component')->with('value2', $value2);
    }
}
