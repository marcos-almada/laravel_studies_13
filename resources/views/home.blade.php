<x-layouts.main-layout>
    <div class="display-6 text-center">
        Livewire
    </div>

    <hr>

    @livewire('counter')

    <hr>

    @php
        $php_value = "Valor em PHP"
    @endphp

    @livewire('inline-component', ['value' => 'Valor passado via parâmetro', 'php_value' => $php_value])


</x-layouts.main-layout>
