<?php

namespace App\Livewire;

use Livewire\Component;

class InlineComponent extends Component
{
    public string $name = "Valor da propriedade name";

    public string $value, $php_value;

    public function mount($value, $php_value)
    {
        $this->value = $value;
        $this->php_value = $php_value;
    }

    public function render()
    {
        return <<<'HTML'
                <div>
                    <h1>Eu sou um componente Inline "Raiz"!</h1>
                    <p>Meu HTML mora dentro do PHP.</p>

                    <h2 class="text-danger">{{ $name }}</h2>

                    <h3>O valor passado via parâmetro é: {{ $value }}</h3>
                    <h3>O valor passado via parâmetro PHP é: {{ $php_value }}</h3>
                </div>
            HTML;
    }
}
